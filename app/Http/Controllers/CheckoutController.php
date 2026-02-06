<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Tampilkan form checkout
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->price * $qty,
                ];
                $total += $product->price * $qty;
            }
        }

        return view('checkout.index', compact('products', 'total'));
    }

    /**
     * Proses checkout dan simpan order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        // Hitung subtotal
        $subtotal = 0;
        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal += $product->price * $qty;
            }
        }

        // Buat order
        $order = Order::create([
            'user_id' => auth()->id(),
            'code' => 'NADL-' . strtoupper(Str::random(8)),
            'email' => $validated['email'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'postal_code' => $validated['postal_code'],
            'payment_method' => 'manual',
            'status' => 'pending',
            'subtotal' => $subtotal,
            'shipping_cost' => 0,
            'grand_total' => $subtotal,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Buat order items
        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'qty' => $qty,
                    'line_total' => $product->price * $qty,
                ]);

            }
        }

        // Kosongkan cart
        session()->forget('cart');

        return redirect()->route('payment.show', $order->code);

    }

    /**
     * Halaman sukses
     */
    public function success($code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        return view('checkout.success', compact('order'));
    }
}
