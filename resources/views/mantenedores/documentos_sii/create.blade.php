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
                    <strong>Tipos de Documentos del SII</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">

        </div>
    </div>
    <div class="col-md-4 wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5> Agregar Tipo de Documento</h5>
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
                        <div class="col-md-11">

                            <form name="frmCrear" method="POST" action="{{ route('documentos_sii.store') }}">
                                {{csrf_field()}}
                                
                                <div class="form-group">
                                    <label for="">* ID de BSale</label>
                                    <input type="text" name="id" class="form-control" value="{{old('id')}}">
                                </div>
                                <div class="form-group">
                                    <label for="">* Documento</label>
                                    <input type="text" name="documento" class="form-control" value="{{old('documento')}}">
                                </div>
                                <div class="form-group">
                                    <label for="">Nombre Corto</label> (máximo 5 caracteres)
                                    <input type="text" name="nombre_corto" class="form-control" maxlength="5" value="{{old('nombre_corto')}}">
                                </div>
                                <div class="form-group">
                                    <label for="">Es Documento de Compra ?</label> (SI = se muestra en listado)
                                    <select name="es_de_compra" class="form-control">
                                        <option value="0" {{ old('es_de_compra') == 0? 'selected' : '' }}>NO</option>
                                        <option value="1" {{ old('es_de_compra') == 1? 'selected' : '' }}>SI</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">Enviar Correo</label> (SI = se enviará correo cuando llegue este tipo de documento)
                                    <select name="enviar_correo" class="form-control">
                                        <option value="0" {{ old('enviar_correo') == 0? 'selected' : '' }}>NO</option>
                                        <option value="1" {{ old('enviar_correo') == 1? 'selected' : '' }}>SI</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">Colorear la Fila</label>
                                    <input type="color" id="color" name="color"  value="#FFFFFF">
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary" type="submit" onclick="frmCrear.submit();this.disabled=true"><i class="fa fa-save"></i> Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Lista de documentos del SII existentes </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-example" >
                            <thead>
                            <tr>
                                <th width="7%"> ID BSale </th>
                                <th width="50%"> Tipo Documento </th>
                                <th width="10%"> Nombre Corto </th>
                                <th width="10%"> Es Doc de Compra </th>
                                <th width="7%"> Enviar Correo </th>
                                <th width="6%"> Color </th>
                                <th width="4%" class="text-rigth"> Opc</th>
                                <th width="6%" class="text-left">iones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($documentos as $row)
                                <tr>
                                    <td>
                                        {{ @$row->id }}
                                    </td>
                                    <td>
                                        {{ @$row->documento }}
                                    </td>
                                    <td>
                                        {{ $row->nombre_corto }}
                                    </td>
                                    <td>
                                        {{ $row->es_de_compra == 0 ? "NO" : "SI" }}
                                    </td>
                                    <td>
                                        {{ $row->enviar_correo == 0 ? "NO" : "SI" }}
                                    </td>
                                    <td style="background-color:{{ $row->color }} ">
                                        
                                    </td>
                                    <td>
                                        <a href="{{ url('/documentos_sii/'.$row->id.'/edit') }}" ><i class="fa fa-edit" title="Editar Registro"></i></a>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{route('documentos_sii.destroy',$row->id)}}" accept-charset="UTF-8" class="delete-row">
                                            {{csrf_field()}}
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" title="Eliminar"><i class="text danger fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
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

        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                autoWidth: false,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Tipos de Documentos SII'},
                    {extend: 'pdf', title: 'Tipos de Documentos SII'},

                    {extend: 'print',
                        customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ],
                "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
            });

        });

        $(document).on('submit', '.delete-row', function(e){
            var form = this;
            e.preventDefault();
            swal({ 
                    title: "¿Seguro que deseas eliminar el tipo de documento?", 
                    text: "No podrás deshacer este paso...", 
                    type: "warning", 
                    showCancelButton: true,
                    cancelButtonText: "Cancelar", 
                    cancelButtonColor: "#339933",
                    confirmButtonColor: "#DD6B55", 
                    confirmButtonText: "Continuar!", 
                    closeOnConfirm: false
                },
                function(isConfirm){
                    if(isConfirm){
                        form.submit();
                    }
                }
            );
        });
    </script>
@endsection