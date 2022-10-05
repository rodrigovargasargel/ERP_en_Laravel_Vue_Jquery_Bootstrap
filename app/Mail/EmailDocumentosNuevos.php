<?php

namespace App\Mail;

use App\Models\DocumentoTerceros;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailDocumentosNuevos extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $documentos;
    public $tipo;
    public $arr_titulo = array( 
                                1 => "Recepción Documentos de Terceros",
                                2 => "Recepción Documentos de Terceros", 
                            );

    public function __construct($documentos, $tipo)
    {
        $this->documentos = $documentos;
        $this->tipo = $tipo;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->arr_titulo[$this->tipo])
                ->markdown('emails.documentos-nuevos')
                ->with([
                            'documentos' => $this->documentos,
                            'tipo' => $this->tipo,
                            'titulo' => $this->arr_titulo[$this->tipo]
                ]);
    }
}