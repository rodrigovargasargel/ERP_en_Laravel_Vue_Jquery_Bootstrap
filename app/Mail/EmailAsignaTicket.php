<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketOt;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailAsignaTicket extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $ticket;
    public $tipo;
    public $arr_titulo = array( 
                                1 => "Asignación Ticket de Soporte N° ", 
                                2 => "Ásignación Orden de Trabajo para Ticket N° ",
                            );

    public function __construct(Ticket $ticket, $tipo)
    {
        $this->ticket = $ticket;
        $this->tipo = $tipo;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Asignación ticket '.$this->ticket->id)
        ->markdown('emails.asigna-ticket')
        ->with([
            'ticket' => $this->ticket,
            'tipo' => $this->tipo,
            'titulo' => $this->arr_titulo[$this->tipo].$this->ticket->id
        ]);
    }
}