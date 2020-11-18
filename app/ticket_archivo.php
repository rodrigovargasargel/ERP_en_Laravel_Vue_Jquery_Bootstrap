<?php

namespace App;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;

class ticket_archivo extends Model
{
    protected $table = 'ticket_archivos';

    public function ticket(){
        return $this->belongsTo(Ticket::class,'ticket_id');
    }
}
