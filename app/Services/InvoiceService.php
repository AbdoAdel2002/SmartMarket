<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function generate(Order $order): string
    {
        // Basic stub for future integration; actual PDF rendering happens in controller
        return 'invoice-'.$order->order_number.'.pdf';
    }

    public function renderPdfForOrder(Order $order)
    {
        try {
            return Pdf::loadView('pdf.invoice', ['order' => $order, 'invoice_date' => now()]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
