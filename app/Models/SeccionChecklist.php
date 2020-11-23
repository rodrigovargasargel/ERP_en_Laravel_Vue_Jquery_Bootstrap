<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeccionChecklist extends Model
{
    protected $table = 'seccion_checklist';

    protected $fillable = ['nombre','ticket_checklists_id'];

    public function checklist()
    {
        return $this->belongsTo(Checklist::class, 'ticket_checklists_id');
    }

    public function parametros(){
        return $this->belongsToMany(Parametro::class, 'seccion_checklist_has_parametro', 'seccion_checklist_id', 'parametro_id')
        ->withPivot(['id']);
    }
}
