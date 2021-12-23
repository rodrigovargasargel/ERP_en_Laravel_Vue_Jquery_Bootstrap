<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketOt;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailCobroOt extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $ticket;
    public $tipo;
    public $usuario;
    public $arr_titulo = array( 
                                1 => "Se ha modificado cobrable de OT N° ",
                                2 => "Se ha valorizado OT N° ", 
                            );

    public function __construct(Ticket $ticket, $tipo)
    {
        $this->ticket = $ticket;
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
        return $this->subject($this->arr_titulo[$this->tipo].$this->ticket->id)
        ->markdown('emails.valoriza-ot')
        ->with([
                    'ticket' => $this->ticket,
                    'tipo' => $this->tipo,
                    'usuario' => $this->usuario,
                    'titulo' => $this->arr_titulo[$this->tipo].$this->ticket->id
        ]);
    }
}