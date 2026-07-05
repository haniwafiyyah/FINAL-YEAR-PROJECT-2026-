<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AmendedInvoiceMail extends Mailable
{
    public $invoice;

    protected $pdfPath;

    public function __construct($invoice, $pdfPath)
    {
        $this->invoice = $invoice;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this
            ->subject('Amended Tax Invoice - The RuMa Hotel')
            ->view('emails.amended_invoice')
            ->attach($this->pdfPath);
    }
}