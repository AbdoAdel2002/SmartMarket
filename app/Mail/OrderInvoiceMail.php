<?php

namespace App\Mail;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice #INV-' . $this->order->order_number . ' – Smart Market',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
            with: ['order' => $this->order],
        );
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        $this->order->loadMissing(['items.product', 'user', 'branch']);

        $pdf = Pdf::loadView('pdf.invoice', [
            'order'        => $this->order,
            'invoice_date' => now(),
        ]);

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                'invoice-' . $this->order->order_number . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
