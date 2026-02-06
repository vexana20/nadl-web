<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $statusMessage;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->statusMessage = $this->getStatusMessage();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Update Status Pesanan #{$this->order->code} - NADL",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
        );
    }

    private function getStatusMessage(): string
    {
        return match ($this->order->status) {
            'pending' => 'Pesanan Anda sedang menunggu pembayaran.',
            'paid' => 'Pembayaran berhasil! Pesanan Anda sedang diproses.',
            'processing' => 'Pesanan Anda sedang diproses dan akan segera dikirim.',
            'shipped' => 'Pesanan Anda sudah dikirim! Mohon pantau status pengiriman.',
            'completed' => 'Pesanan Anda telah selesai. Terima kasih telah berbelanja!',
            'cancelled' => 'Pesanan Anda telah dibatalkan.',
            default => 'Status pesanan Anda telah diperbarui.',
        };
    }
}
