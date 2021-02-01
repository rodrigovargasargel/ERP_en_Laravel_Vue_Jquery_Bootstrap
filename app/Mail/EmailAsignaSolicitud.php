<?php

namespace App\Mail;

use App\Models\OcSolicitud;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class EmailAsignaSolicitud extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $soli;
    public $tipo;
    public $usuario;
    public $arr_titulo = array( 
                                OcSolicitud::STATUS_CREADA => "Solicitud pendiente de aprobación", 
                                OcSolicitud::STATUS_RECHAZADA => "Solicitud de Orden de Compra rechazada",
                                OcSolicitud::STATUS_APROBADA => "Solicitud de Orden de Compra aprobada"
                            );

    public function __construct(OcSolicitud $soli, $tipo)
    {
        $this->soli = $soli;
        $this->tipo = $tipo;
        $this->usuario = Auth::user()->nombre;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->arr_titulo[$this->tipo])
        ->markdown('emails.asigna-solicitud')
        ->with([
            'soli' => $this->soli,
            'tipo' => $this->tipo,
            'usuario' => $this->usuario,
            'titulo' => $this->arr_titulo[$this->tipo]
        ]);
    }
}