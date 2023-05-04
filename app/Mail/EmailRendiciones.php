<?php

namespace App\Mail;

use App\Models\Rendicion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class EmailRendiciones extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $id;
    public $motivo;
    public $titulo;
    public $rendicion;
    public $msge_email;

    public function __construct($id, $motivo, $titulo, $rendicion, $msge_email)
    {
        $this->id = $id;
        $this->motivo = $motivo;
        $this->titulo = $titulo;
        $this->rendicion = $rendicion;
        $this->msge_email = $msge_email;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->titulo)
        ->markdown('emails.envia-rendicion')
        ->with([
            'id' => $this->id,
            'motivo' => $this->motivo,
            'titulo' => $this->titulo,
            'rendicion' => $this->rendicion,
            'msge_email' => $this->msge_email
        ]);
    }
}