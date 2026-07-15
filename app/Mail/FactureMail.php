<?php

namespace App\Mail;

use App\Models\Vente;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vente;
    public $pdf;

    /**
     * Create a new message instance.
     */
    public function __construct(Vente $vente)
    {
        $this->vente = $vente;
        // Génération du PDF automatiquement
        $this->pdf = Pdf::loadView('ventes.pdf', compact('vente'));
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Facture N° ' . $this->vente->numero_facture)
                    ->view('emails.facture')
                    ->attachData($this->pdf->output(), 'facture-'.$this->vente->numero_facture.'.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}