<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class mantenedor_site extends Model
{
    protected $table = 'mantenedor_site';
    public $timestamps = false;
    use SoftDeletes;
}
