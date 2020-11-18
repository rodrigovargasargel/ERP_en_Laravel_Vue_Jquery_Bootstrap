<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketHorario extends Model
{
    protected $table = 'ticket_horarios';


    protected $fillable = ['hora_desde','hora_hasta'];


    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'ticket_horarios_id', 'id');
    }
}
