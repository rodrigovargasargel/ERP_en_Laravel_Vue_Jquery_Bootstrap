<?php

namespace App\Mail;

use App\Models\OrdenesCompra;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class EmailAsignaOC extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $oc;
    public $tipo;
    public $usuario;
    public $arr_titulo = array( OrdenesCompra::STATUS_PROCESO => "Orden de Compra en proceso de creación", 
                                OrdenesCompra::STATUS_CREADA => "Orden de Compra pendiente de aprobación", 
                                OrdenesCompra::STATUS_RECHAZADA => "Orden de Compra rechazada",
                                OrdenesCompra::STATUS_APROBADA => "Orden de Compra aprobada",
                                OrdenesCompra::STATUS_RECHAZO1 => "Orden de Compra rechazada por Finanzas",
                                OrdenesCompra::STATUS_APROBADA1 => "Orden de Compra aprobada por Finanzas",
                                OrdenesCompra::STATUS_RECHAZO2 => "Orden de Compra rechazada por Gerencia",
                                OrdenesCompra::STATUS_APROBADA2 => "Orden de Compra aprobada por Gerencia",
                                OrdenesCompra::STATUS_ENVIADA => "Orden de Compra enviada a proveedor",
                                
                                OrdenesCompra::STATUS_BACKORDER => "Orden de Compra en backorder"
                            );


    public function __construct(OrdenesCompra $oc, $tipo)
    {
        $this->oc = $oc;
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
        ->markdown('emails.asigna-oc')
        ->with([
            'oc' => $this->oc,
            'tipo' => $this->tipo,
            'usuario' => $this->usuario,
            'titulo' => $this->arr_titulo[$this->tipo]
        ]);
    }
}