@extends('layouts.app')

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="">Home</a>
                </li>
                <li>
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Detalle Compra</strong>
                </li>
            </ol>
        </div>

    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-10">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                        <h5><i class="fa fa-shopping-cart"> </i>  Agregar Detalle a la  Compra <small> {{$compra_id}}</small></h5>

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

                            <form name="frmCompra" method="post" action="{{ url('inventarios/compras_guardar') }}">
                            {{csrf_field()}}

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection