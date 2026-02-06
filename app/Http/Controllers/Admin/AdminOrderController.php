<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\AdminNotification;
use App\Mail\OrderStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminOrderController extends Controller
{
    /**
     * Tampilkan semua pesanan
     */
    public function index(Request $request)
    {
        $query = Order::with('items')->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by code or customer name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15);
        
        // Stats
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $paidOrders = Order::where('status', 'paid')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();

        return view('admin.orders.index', compact('orders', 'totalOrders', 'pendingOrders', 'paidOrders', 'processingOrders', 'shippedOrders'));
    }

    /**
     * Tampilkan detail pesanan
     */
    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status pesanan
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $validated['status']]);

        // Send email notification
        try {
            if ($order->email) {
                Mail::to($order->email)->send(new OrderStatusMail($order));
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send order status email: ' . $e->getMessage());
        }

        // Create admin notification
        AdminNotification::notify(
            'order',
            'Status Pesanan Diperbarui',
            "Status pesanan {$order->code} diubah dari {$oldStatus} menjadi {$validated['status']}.",
            ['order_id' => $order->id, 'order_code' => $order->code, 'old_status' => $oldStatus, 'new_status' => $validated['status']]
        );

        return back()->with('success', "Status pesanan {$order->code} berhasil diupdate menjadi {$validated['status']}.");
    }
}
