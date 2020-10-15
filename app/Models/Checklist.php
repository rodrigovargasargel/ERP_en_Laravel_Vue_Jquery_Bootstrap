<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    protected $table = 'ticket_checklists';

    protected $fillable = ['nombre'];

    public function secciones()
    {
        return $this->hasMany(SeccionChecklist::class, 'ticket_checklists_id', 'id');
    }
}
