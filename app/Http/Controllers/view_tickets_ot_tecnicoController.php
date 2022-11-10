<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use view_tickets_ot_tecnico;

class view_tickets_ot_tecnicoController extends Controller
{
    
public function index(){

    $consulta=view_tickets_ot_tecnico::query()->get();
    dd($consulta);
}

}
