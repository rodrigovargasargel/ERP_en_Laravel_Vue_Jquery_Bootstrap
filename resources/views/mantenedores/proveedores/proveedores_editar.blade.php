@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Editar proveedor</div>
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
                        <form name="frmProveedor" method="post" action="{{ url('mantenedores/proveedores_modificar') }}">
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
                                <label for="">Contacto</label>
                                <input type="text" name="contacto" class="form-control" value="{{$consulta[0]->contacto}}">
                            </div>
                            <div class="form-data">
                                <label for="">Correo</label>
                                <input type="text" name="correo" class="form-control" value="{{$consulta[0]->correo}}">
                            </div>
                            <div class="form-data">
                                <label for="">Rut</label>
                                <input type="text" name="rut" class="form-control" value="{{$consulta[0]->rut}}">
                            </div>
                            <div class="form-data">
                                <label for="">Dv</label>
                                <input type="text" name="dv" class="form-control" value="{{$consulta[0]->dv}}">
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
