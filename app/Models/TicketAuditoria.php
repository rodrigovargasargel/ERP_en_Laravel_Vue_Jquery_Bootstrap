<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\User;

class TicketAuditoria extends Model
{
    protected $table = 'ticket_auditoria';
    protected $fillable = ['comentario','evento_id','usuarios_id','tickets_id'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'tickets_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuarios_id');
    }

    public function ticket_auditoria_evento()
    {
        return $this->belongsTo(TicketAuditoriaEvento::class, 'evento_id');
    }

}
