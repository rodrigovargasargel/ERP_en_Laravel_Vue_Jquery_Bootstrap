<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoSii;
use App\Models\DocumentoTerceros;
use App\User;

class DocumentoSiiController extends Controller
{
    public function index()
    {
        return redirect()->route('documentos_sii.create');
    }

    public function create(){
        $documentos = DocumentoSii::orderBy('documento')->get();
        return view('mantenedores.documentos_sii.create', ['documentos'=>$documentos]);
    }


    public function store(Request $request){
        $request->validate([
            'id'=>'required',
            'documento'=>'required'
        ]);
        $documento = DocumentoSii::create($request->all());

        return redirect()->route('documentos_sii.create')->with('success', 'Tipo de Documento creado correctamente.');
    }


    public function edit( $id ){
        $documento = DocumentoSii::find( $id );
        return view('mantenedores.documentos_sii.edit', ['documento'=>$documento]);
    }


    public function update(Request $request, $id){
        $request->validate([
            'id'=>'required',
            'documento'=>'required'
        ]);
        $documento = DocumentoSii::find( $id );
        $documento->fill($request->all())->save();

        return redirect()->route('documentos_sii.create')->with('success', 'Tipo de Documento modificado correctamente.');
    }


    public function destroy($id)
    {
        $documento = DocumentoSii::find( $id );
        $docs = DocumentoTerceros::where('tipo_documento', $id)->first();
        if (isset($docs->id)) {
            return redirect()->route('documentos_sii.create')->with('success', 'Tipo de Documento ya se ha utilizado en Documentos de Terceros ... No se puede eliminar... ');
        }

        DocumentoSii::destroy($id);
        return redirect()->route('documentos_sii.create')->with('success', 'Tipo de Documento eliminado correctamente.');

    }
   
}
