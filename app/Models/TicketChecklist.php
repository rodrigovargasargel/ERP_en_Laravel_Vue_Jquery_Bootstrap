<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketChecklist extends Model
{
    protected $table = 'checklists';

    protected $fillable = ['tickets_id','ticket_checklists_id'];

    public function respuestas()
    {
        return $this->hasMany(ChecklistRespuesta::class, 'checklists_id', 'id');
    }
}
