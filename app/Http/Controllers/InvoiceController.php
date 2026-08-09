<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Reservation $reservation)
    {
        $reservation->load([
            'user',
            'room',
        ]);

        $pdf = Pdf::loadView(
            'invoices.reservation',
            compact('reservation')
        );

        return $pdf->download(
            'facture-reservation-' . $reservation->id . '.pdf'
        );
    }
}