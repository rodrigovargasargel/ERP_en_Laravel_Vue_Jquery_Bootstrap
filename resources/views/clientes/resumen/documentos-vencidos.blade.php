<div class="col-md-12">
    <div class="panel">
        <div class="panel-body">
            <div class="row">
                <div class="row">
                    <h3>
                    @if ($vencidos['totalDocumentos'] > 0)
                        <span style="color: red;">{{$vencidos['totalDocumentos']}}</span>
                        <span> Documento(s) Vencido(s)</span>
                        <i class="fa fa-eye verDocVencidos" title="Ver Documentos Vencidos"></i>
                    @else
                        <span  style="color: green;"> NO hay Documento(s) Vencido(s)</span>
                    @endif
                    </h3>
                    <div class="col-md-12">
                        <h4>Total Adeudado $ {{$vencidos['totalDeuda']}}</h4>
                    </div>
                </div>
                @include ('clientes.resumen.ModalDocVencidos')
                
                
            </div>
        </div>
    </div>
</div>