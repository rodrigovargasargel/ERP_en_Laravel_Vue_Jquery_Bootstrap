<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Contacto_Factibilidad;

class CorreoCotizacion extends Mailable
{
    use Queueable, SerializesModels;

    public $contacto_factibilidad;
    public $archivos;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Contacto_Factibilidad $contacto_factibilidad, $archivos)
    {
        $this->contacto_factibilidad = $contacto_factibilidad;
        $this->archivos = $archivos;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->subject('Teledata ERP - Cotización')
        ->markdown('emails.cotizacion')
        ->with([
            'factibilidad' => $this->contacto_factibilidad
        ]);

        foreach ($this->archivos as $key => $nombre) {
            $email->attach(public_path().'/storage/cotizaciones/'.$nombre);
        }
        
        return $email;
        //return $this->view('view.name');
    }
}
