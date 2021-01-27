<?php

namespace App\Mail;

use App\Models\OrdenesCompra;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class EmailEnviaOC extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $oc;
    public $pdf;

    public function __construct(OrdenesCompra $oc, $pdf)
    {
        $this->oc = $oc;
        $this->pdf = $pdf;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Envío de Orden de Compra")
        ->markdown('emails.envia-oc')
        ->attachData($this->pdf->output(), 'orden_compra_'.$this->oc->id.'.pdf')
        ->with([ 'oc' => $this->oc]);
    }
}