<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller

{
    public function __construct()
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Tampilkan halaman pembayaran dengan Midtrans Snap
     */
    public function show($code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        
        if ($order->status === 'paid') {
            return redirect()->route('payment.success', $order->code);
        }

        // Cek apakah Midtrans dikonfigurasi
        $midtransConfigured = !empty(config('midtrans.server_key')) && !empty(config('midtrans.client_key'));

        if ($midtransConfigured) {
            // Generate Snap Token
            $snapToken = $this->generateSnapToken($order);
            $clientKey = config('midtrans.client_key');
            $isProduction = config('midtrans.is_production');
            
            return view('payment.midtrans', compact('order', 'snapToken', 'clientKey', 'isProduction'));
        } else {
            // Fallback ke mode simulasi
            return $this->showSimulated($order);
        }
    }

    /**
     * Generate Midtrans Snap Token
     */
    private function generateSnapToken($order)
    {
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->qty,
                'name' => substr($item->product_name, 0, 50), // Max 50 chars
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->code,
                'gross_amount' => $order->grand_total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->name,
                'email' => $order->email,
                'phone' => $order->phone,
                'billing_address' => [
                    'address' => $order->address_line,
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                    'country_code' => 'IDN',
                ],
                'shipping_address' => [
                    'first_name' => $order->name,
                    'address' => $order->address_line,
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                    'phone' => $order->phone,
                    'country_code' => 'IDN',
                ],
            ],
            'callbacks' => [
                'finish' => route('payment.finish', $order->code),
            ],
        ];

        try {
            return Snap::getSnapToken($params);
        } catch (\Exception $e) {
            \Log::error('Midtrans Snap Token Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fallback: Tampilkan mode simulasi jika Midtrans belum dikonfigurasi
     */
    private function showSimulated($order)
    {
        $paymentMethods = [
            'bank_transfer' => [
                'name' => 'Transfer Bank',
                'icon' => '🏦',
                'options' => [
                    'bca' => ['name' => 'BCA Virtual Account'],
                    'bni' => ['name' => 'BNI Virtual Account'],
                    'bri' => ['name' => 'BRI Virtual Account'],
                    'mandiri' => ['name' => 'Mandiri Bill Payment'],
                ]
            ],
            'ewallet' => [
                'name' => 'E-Wallet',
                'icon' => '📱',
                'options' => [
                    'gopay' => ['name' => 'GoPay'],
                    'shopeepay' => ['name' => 'ShopeePay'],
                ]
            ],
        ];

        return view('payment.show', compact('order', 'paymentMethods'));
    }

    /**
     * Webhook: Terima notifikasi dari Midtrans
     */
    public function webhook(Request $request)
    {
        try {
            $notification = new Notification();
            
            $transactionStatus = $notification->transaction_status;
            $orderId = $notification->order_id;
            $fraudStatus = $notification->fraud_status;

            $order = Order::where('code', $orderId)->with('items')->first();
            
            if (!$order) {
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            $previousStatus = $order->status;

            // Handle status
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update(['status' => 'paid', 'payment_method' => $notification->payment_type]);
                    if ($previousStatus !== 'paid') {
                        $this->reduceStock($order);
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                $order->update(['status' => 'paid', 'payment_method' => $notification->payment_type]);
                if ($previousStatus !== 'paid') {
                    $this->reduceStock($order);
                }
            } else if ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update(['status' => 'cancelled']);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }


    /**
     * Callback setelah pembayaran dari Midtrans
     */
    public function finish(Request $request, $code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        
        // Cek status dari query string (dari Midtrans redirect)
        $transactionStatus = $request->get('transaction_status');
        
        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            if ($order->status !== 'paid') {
                $order->update(['status' => 'paid']);
                $this->reduceStock($order);
            }
            return redirect()->route('payment.success', $order->code);
        } else if ($transactionStatus === 'pending') {
            return view('payment.pending-midtrans', compact('order'));
        } else {
            return redirect()->route('payment.show', $order->code)
                ->with('error', 'Pembayaran dibatalkan atau gagal');
        }
    }

    /**
     * Halaman sukses pembayaran
     */
    public function success($code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        return view('payment.success', compact('order'));
    }

    // ==========================================
    // SIMULATED PAYMENT (jika Midtrans belum setup)
    // ==========================================

    /**
     * Proses pemilihan metode pembayaran (simulasi)
     */
    public function process(Request $request, $code)
    {
        $order = Order::where('code', $code)->firstOrFail();
        
        $validated = $request->validate([
            'payment_method' => 'required|string',
            'payment_channel' => 'required|string',
        ]);

        $order->update([
            'payment_method' => $validated['payment_method'] . '_' . $validated['payment_channel'],
        ]);

        $paymentDetails = $this->generatePaymentDetails($validated['payment_method'], $validated['payment_channel'], $order);

        return view('payment.pending', compact('order', 'paymentDetails'));
    }

    /**
     * Simulasi konfirmasi pembayaran
     */
    public function confirm($code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        
        if ($order->status !== 'paid') {
            $order->update(['status' => 'paid']);
            $this->reduceStock($order);
            
            // Kirim email notifikasi ke pembeli
            try {
                if ($order->email) {
                    \Mail::to($order->email)->send(new \App\Mail\OrderStatusMail($order));
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send payment confirmation email: ' . $e->getMessage());
            }
        }
        
        return redirect()->route('payment.success', $order->code);
    }

    /**
     * Kurangi stok produk setelah pembayaran berhasil
     */
    private function reduceStock($order)
    {
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $newStock = max(0, $product->stock - $item->qty);
                $product->update(['stock' => $newStock]);
            }
        }
    }

    private function generatePaymentDetails($method, $channel, $order)
    {
        $details = [
            'method' => $method,
            'channel' => $channel,
            'order_code' => $order->code,
            'amount' => $order->grand_total,
            'expired_at' => now()->addHours(24)->format('d M Y, H:i'),
        ];

        if ($method === 'bank_transfer') {
            $details['va_number'] = '8810' . str_pad($order->id, 10, '0', STR_PAD_LEFT);
            $details['bank_name'] = strtoupper($channel);
        } elseif ($method === 'ewallet') {
            $details['qr_code'] = true;
        }

        return $details;
    }
}
