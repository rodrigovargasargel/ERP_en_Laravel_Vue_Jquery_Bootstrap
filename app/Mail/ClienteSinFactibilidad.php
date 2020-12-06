<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Contacto_Factibilidad;

class ClienteSinFactibilidad extends Mailable
{
    use Queueable, SerializesModels;

    public $factibilidad;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Contacto_Factibilidad $factibilidad)
    {
        $this->factibilidad = $factibilidad;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Teledata ERP - Sin Factibilidad')
        ->markdown('emails.sin-factibilidad')
        ->with([
            'factibilidad' => $this->factibilidad
        ]);
    }
}
