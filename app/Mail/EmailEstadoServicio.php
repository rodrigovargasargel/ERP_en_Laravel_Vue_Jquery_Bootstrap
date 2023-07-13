<?php

namespace App\Mail;

use App\Models\Servicio;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class EmailEstadoServicio extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $usuario;
    public $servicio;
    public $tipo;
    public $arr_titulo = array( 
                                1 => "Cambio Estado Servicio",
                                2=> "Aviso de Corte Comercial "
                            );

    public function __construct(Servicio $servicio, $tipo)
    {
        $this->servicio = $servicio;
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
        $asunto="Modificación Servicio código Desde ".$this->usuario;
        if ($this->tipo==2){

            $asunto="Aviso de Corte Comercial Serv. Cod: ";
        }

        return $this->subject($asunto. $this->servicio->Codigo)
        ->markdown('emails.estado-servicio')
        ->with([
            'servicio' => $this->servicio,
            'tipo' => $this->tipo,
            'titulo' => $this->arr_titulo[$this->tipo],
            'usuario' => $this->usuario
        ]);
    }
}