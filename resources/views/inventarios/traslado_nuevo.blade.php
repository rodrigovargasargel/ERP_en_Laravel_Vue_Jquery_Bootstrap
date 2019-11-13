@extends('layouts.app')
@section('title')
    Traslados
@endsection
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Nuevo Traslado</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">


        </div>
    </div>

    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5><i class="fa fa-exchange"></i>  Nuevo Traslado</h5>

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
                                    <form name="frmTraslado" id="frmTraslado" method="post"  action="{{ url('inventarios/traslado_guardar') }}">
                                        {{csrf_field()}}
                                        <div class="form-group">
                                            <label><strong>Bodega Origen</strong></label>
                                            <select name="bodega_origen" id="bodega_origen" class="form-control">
                                                @foreach($bodegas as $bodega)
                                                <option value="{{$bodega->id}}">{{$bodega->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label><strong>Bodega Destino</strong></label>
                                            <select name="bodega_destino" id="bodega_destino" class="form-control">
                                                <option value="">-Seleccione-</option>
                                                @foreach($bodegas2 as $bodega2)
                                                    <option value="{{$bodega2->id}}" {{ old('bodega_destino') == $bodega2->id ? 'selected' : '' }}>{{$bodega2->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Motivo del traslado </label>
                                            <textarea cols="10" rows="2" name="motivo" id="motivo" class="form-control">{{old('obs')}}</textarea>

                                        </div>

                                        <div class="form-group">
                                            <div class="form-actions pull-right">
                                                <button type="submit" class="btn btn-primary" name="Agregar" onclick="frmBodega.submit();this.disabled=true" ><i class="fa fa-plus"></i> Agregar Productos</button>
                                            </div>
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