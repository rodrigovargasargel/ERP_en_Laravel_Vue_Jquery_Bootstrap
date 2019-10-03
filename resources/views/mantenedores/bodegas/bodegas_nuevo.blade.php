@extends('layouts.app')

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Data Tables</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="">Home</a>
                </li>
                <li>
                    <a>Tables</a>
                </li>
                <li class="active">
                    <strong>Data Tables</strong>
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
                                <h5>Ubicaciones <small> Bodegas, CC, Unidades de almacenaje</small></h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-user">
                                        <li><a href="#">Config option 1</a>
                                        </li>
                                        <li><a href="#">Config option 2</a>
                                        </li>
                                    </ul>
                                    <a class="close-link">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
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

                                    <form name="frmBodega" method="post" action="{{ url('mantenedores/bodegas_guardar') }}">
                                        {{csrf_field()}}
                                        <div class="form-group">
                                            <label>Nombre</label>
                                            <input type="text" name="nombre" class="form-control" value="{{old('nombre')}}">
                                        </div>
                                        <div class="form-group">
                                            <label >Dirección</label>
                                            <input type="text" name="direccion" class="form-control" value="{{old('direccion')}}">
                                        </div>
                                        <div class="form-group">
                                            <label >Télefono</label>
                                            <input type="text" name="telefono" class="form-control" value="{{old('telefono')}}">
                                        </div>
                                        <div class="form-group">
                                            <label >Persona Id</label>
                                            <input type="text" name="personal_id" class="form-control" value="{{old('personal_id')}}">
                                        </div>
                                        <div class="form-group">
                                            <label >Correo</label>
                                            <input type="text" name="correo" class="form-control" value="{{old('correo')}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Principal</label>
                                            <input type="text" name="principal" class="form-control" value="{{old('principal')}}">
                                        </div>
                                        <br>
                                        <div class="form-group">
                                            <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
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
