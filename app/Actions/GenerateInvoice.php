<?php

namespace App\Actions;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Traits\Localizable;

class GenerateInvoice
{
    use Localizable;

    public function execute(Transaction $transaction): PDF
    {
        /** @var PDF $pdf */
        $pdf = $this->withLocale(
            $transaction->user->language,
            fn () => PdfFacade::loadView('users.invoice', [
                'transaction' => $transaction,
            ])
        );

        return $pdf->save($transaction->invoice_path, config('filesystems.default'));
    }
}
