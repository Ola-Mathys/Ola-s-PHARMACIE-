<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $stockFaible;
    public $perimes;

    public function __construct($stockFaible, $perimes)
    {
        $this->stockFaible = $stockFaible;
        $this->perimes = $perimes;
    }

    public function build()
    {
        return $this->subject('Alerte stock - Ola\'s PHARMACIE')
                    ->view('emails.stock_alert');
    }
}