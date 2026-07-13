<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BillingPaymentEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaksi;
    public $paymentUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($transaksi, $paymentUrl)
    {
        $this->transaksi = $transaksi;
        $this->paymentUrl = $paymentUrl;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Informasi Pembayaran Pesanan #' . $this->transaksi->no_transaksi)
            ->view('components.email.billing_payment');
    }
}
