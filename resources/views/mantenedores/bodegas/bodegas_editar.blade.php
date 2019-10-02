@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Bodegas</div>
                    <div class="head-list">

                    </div>
                    <div class="card-body">
                        <div>
                            @if (count($errors)>0)
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach($errors->all() as $error)
                                            <li>{{$error}}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <form name="frmBodega" method="post" action="{{ url('mantenedores/bodegas_modificar') }}">
                            {{--                            {{csrf_token()}}--}}
                            //permite enviar el post con los datos
                            {{csrf_field()}}
                            <div class="form-data">
                                <label for="">Nombre</label>
                                <input type="hidden" name="id" value="{{$consulta[0]->id}}">
                                <input type="text" name="nombre" class="form-control" value="{{$consulta[0]->nombre}}">
                            </div>
                            <div class="form-data">
                                <label for="">Dirección</label>
                                <input type="text" name="direccion" class="form-control" value="{{$consulta[0]->direccion}}">
                            </div>
                            <div class="form-data">
                                <label for="">Télefono</label>
                                <input type="text" name="telefono" class="form-control" value="{{$consulta[0]->telefono}}">
                            </div>
                            <div class="form-data">
                                <label for="">Persona Id</label>
                                <input type="text" name="personal_id" class="form-control" value="{{$consulta[0]->personal_id}}">
                            </div>
                            <div class="form-data">
                                <label for="">Correo</label>
                                <input type="text" name="correo" class="form-control" value="{{$consulta[0]->correo}}">
                            </div>
                            <div class="form-data">
                                <label for="">Principal</label>
                                <input type="text" name="principal" class="form-control" value="{{$consulta[0]->principal}}">
                            </div>
                            <br>
                            <div class="form-data">
                                <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
