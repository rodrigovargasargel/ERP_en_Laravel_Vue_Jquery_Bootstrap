<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\Contacto;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ContactoController extends Controller
{

	public function index()
    {
        $contactos = Contacto::OrderBy('contacto')->get();
        return view('contactos.index',['contactos'=>$contactos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contacto'=>'required',
            'rut'=>'required'
        ]); 
        $contacto = Contacto::create($request->all());

        return json_encode("OK");
    }

    public function update(Request $request, Contacto $contacto)
    {
        $request->validate([
            'contacto'=>'required',
            'rut'=>'required'
        ]);
        $contacto->fill($request->all())->save();

        return json_encode("OK");
    }

    public function getContactos(Cliente $cliente)
    {
        $contactos = Contacto::where('rut',$cliente->rut)->get();
        return DataTables::of($contactos)->editColumn('tipo_contacto', function ($contactos) {
                return @$contactos->tipos_contacto->nombre;})
            ->addColumn('action', function ($contactos) use($cliente) {
                return ' <a class="fa fa-pencil-square-o edit-contacto" cid="'.$contactos->id.'" contacto="'.$contactos->contacto.'" tc="'.$contactos->tipo_contacto.'" correo="'.$contactos->correo.'" fono="'.$contactos->telefono.'" aria-hidden="true" title="Editar"></a>
                        <a class="fa fa-trash-o delete-contacto" e-id="'.$contactos->id.'" cliente="'.$cliente->nombre.'" aria-hidden="true" title="Eliminar"></a>';
            })->rawColumns(['tipo_contacto', 'action'])
                ->make(true);
    }

    public function getContactos2(Cliente $cliente)
    {
        $contactos = Contacto::where('rut',$cliente->rut)->get();
        $retorno = '';
        foreach ($contactos as $value) {
            $retorno .= '<tr><td>'.$value->id.'</td><td>'.$value->contacto.'</td><td>'.@$value->tipos_contacto->nombre.'</td><td>'.$value->correo.'</td><td>'.$value->telefono.'</td><td><a class="fa fa-pencil-square-o edit-contacto" cid="'.$value->id.'" contacto="'.$value->contacto.'" tc="'.$value->tipo_contacto.'" correo="'.$value->correo.'" fono="'.$value->telefono.'" aria-hidden="true" title="Editar"></a><a class="fa fa-trash-o delete-contacto" e-id="'.$value->id.'" cliente="'.$cliente->nombre.'" aria-hidden="true" title="Eliminar"></a></td></tr>';
        }
        return $retorno;
    }

    public function selectContactos($cliente)
    {
        $contactos = Contacto::where('rut',$cliente)->get();
        $list = "";
        if ($contactos->count() > 0) {
            foreach ($contactos as $row) {
                $list .= '<option value="'.$row->contacto.'">'.$row->contacto.'</option>';
            }
        }
        return ($list);
    }

}