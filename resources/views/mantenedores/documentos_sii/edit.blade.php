@extends('layouts.app')

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="">Home</a>
                </li>
                <li>
                    <a>Mantenedores</a>
                </li>
                <li class="active">
                    <strong>Editar Tipos de Documentos del SII</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">

        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-7">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                        <h5>Editar Tipos de Documentos del SII <small> </small></h5>
                    </div>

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

                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-lg-7">
                                <form name="frmEditar" method="POST" action="{{ route('documentos_sii.update', $documento->id) }}">
                                    {{csrf_field()}}
                                    @method('PUT')

                                    <div class="form-group">
                                        <label for="">* ID de BSale</label>
                                        <input type="text" name="id" class="form-control" value="{{$documento->id}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">* Documento</label>
                                        <input type="text" name="documento" class="form-control" value="{{$documento->documento}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">* Nombre Corto</label>
                                        <input type="text" name="nombre_corto" class="form-control" maxlength="5"  value="{{$documento->nombre_corto}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="">Es Documento de Compra ?</label>
                                        <select name="es_de_compra" class="form-control">
                                            <option value="0" {{ $documento->es_de_compra == 0? 'selected' : '' }}>NO</option>
                                            <option value="1" {{ $documento->es_de_compra == 1? 'selected' : '' }}>SI</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Enviar Correo</label>
                                        <select name="enviar_correo" class="form-control">
                                            <option value="0" {{ $documento->enviar_correo == 0? 'selected' : '' }}>NO</option>
                                            <option value="1" {{ $documento->enviar_correo == 1? 'selected' : '' }}>SI</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Colorear la Fila</label>
                                        <input type="color" id="color" name="color"  value="{{$documento->color}}">
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-primary" type="submit" onclick="frmEditar.submit();this.disabled=true"><i class="fa fa-save"></i> Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('mijava')
    <script>
        document.onkeydown=function(evt){
            var keyCode = evt.keyCode;
            if(keyCode == 13)
            {
               return false;
            }
        }
    </script>
@endsection