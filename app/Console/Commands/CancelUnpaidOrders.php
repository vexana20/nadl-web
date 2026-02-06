<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\AdminNotification;
use Illuminate\Console\Command;

class CancelUnpaidOrders extends Command
{
    protected $signature = 'orders:cancel-unpaid';
    protected $description = 'Cancel pending orders that have expired (not paid within 1 hour)';

    public function handle()
    {
        $expiredOrders = Order::where('status', 'pending')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            $order->update(['status' => 'cancelled']);
            
            // Create notification
            AdminNotification::notify(
                'order',
                'Order Dibatalkan Otomatis',
                "Order {$order->code} dibatalkan karena tidak dibayar dalam 1 jam.",
                ['order_id' => $order->id, 'order_code' => $order->code]
            );
            
            $count++;
            $this->info("Cancelled order: {$order->code}");
        }

        $this->info("Total {$count} orders cancelled.");
        return Command::SUCCESS;
    }
}
