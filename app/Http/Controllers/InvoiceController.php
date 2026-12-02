<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        abort_unless(auth()->check(), 403);
        abort_unless(auth()->user()->role === 'admin' || $order->user_id === auth()->id(), 403);

        $order->loadMissing(['items', 'invoice', 'payment']);
        $pdf = Pdf::loadView('invoices.pdf', ['order' => $order])
            ->setPaper('a4', 'portrait');
        $filename = str_replace('/', '-', $order->invoice_number) . '.pdf';

        return $pdf->download($filename);
    }

    public function downloadGuest(Order $order, string $token)
    {
        abort_unless(
            $order->user_id === null && $order->guest_token !== null && hash_equals($order->guest_token, $token),
            404
        );

        $order->loadMissing(['items', 'invoice', 'payment']);
        $pdf = Pdf::loadView('invoices.pdf', ['order' => $order])
            ->setPaper('a4', 'portrait');
        $filename = str_replace('/', '-', $order->invoice_number) . '.pdf';

        return $pdf->download($filename);
    }
}
