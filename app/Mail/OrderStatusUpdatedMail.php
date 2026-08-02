<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $statusLabel = match ($this->order->status) {
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivery Scheduled',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->order->status),
        };

        return new Envelope(
            subject: "Update on your Order #INV-{$this->order->order_number} - {$statusLabel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
            with: ['order' => $this->order],
        );
    }
}
