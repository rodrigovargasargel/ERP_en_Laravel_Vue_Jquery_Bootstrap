@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Rendiciones Tipos</h1>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#crearModal">
            Crear
        </button>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->tipo }}</td>
                    <td>{{ $item->descripcion }}</td>
                    <td>{{ $item->activo }}</td>
                    <td>
                        <a href="#" class="btn btn-primary editar" data-id="{{ $item->id }}" data-toggle="modal" data-target="#editarModal">Editar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="crearModal" tabindex="-1" role="dialog" aria-labelledby="crearModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="crearModalLabel">Crear Rendicion Tipo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="crearForm">
                        <div class="form-group">
                            <label for="tipo">Tipo</label>
                            <input type="text" class="form-control" id="tipo" name="tipo" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                        </div>
                        <div class="form-group">
                            <label for="activo">Activo</label>
                            <select class="form-control" id="activo" name="activo">
                                <option value="1" selected>Activo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="guardarRendicionTipo">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editarModal" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarModalLabel">Editar Rendicion Tipo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editarForm">
                        <div class="form-group">
                            <label for="editarTipo">Tipo</label>
                            <input type="text" class="form-control" id="editarTipo" name="tipo" required>
                        </div>
                        <div class="form-group">
                            <label for="editarDescripcion">Descripción</label>
                            <input type="text" class="form-control" id="editarDescripcion" name="descripcion" required>
                        </div>
                        <div class="form-group">
                            <label for="editarActivo">Activo</label>
                            <select class="form-control" id="editarActivo" name="activo">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="guardarCambios">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    $('#guardarRendicionTipo').click(function(e) {
        e.preventDefault();

        // Obtener los valores de los campos del formulario
        let tipo = $('#tipo').val();
        let descripcion = $('#descripcion').val();
        let activo = $('#activo').val();
        let token = "{{ csrf_token() }}";

        $.ajax({
            url: "{{url('rendicion/store_tipo')}}",
            type: 'POST',
            data: {
                tipo: tipo,
                descripcion: descripcion,
                activo: activo,
                _token: token
            },
            success: function(response) {
                $('#crearModal').modal('hide');

                // Limpiar los campos del formulario
                $('#tipo').val('');
                $('#descripcion').val('');
                $('#activo').val('activo');
                window.location.reload();
            },
            error: function(xhr, status, error) {
                // Manejar el error de la petición AJAX
                console.log(xhr.responseText);
            }
        });
    });

    $('#guardarCambios').click(function(e) {
        e.preventDefault();

        // Obtener el ID del registro a editar
        let id = $('#editarModal').data('id');

        // Obtener los valores de los campos del formulario
        let tipo = $('#editarTipo').val();
        let descripcion = $('#editarDescripcion').val();
        let activo = $('#editarActivo').val();
        let token = "{{ csrf_token() }}";

        $.ajax({
            url: "{{url('rendicion/update_tipo')}}/"+id,
            type: 'POST',
            data: {
                tipo: tipo,
                descripcion: descripcion,
                activo: activo,
                _token: token
            },
            success: function(response) {
                $('#editarModal').modal('hide');
                window.location.reload();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    });

    $('#editarModal').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget); // Botón que abre el modal
        let id = button.data('id'); // Extraer el ID del registro

        $.ajax({
            url: "{{url('rendicion/tipo')}}/"+id,
            type: 'GET',
            success: function(response) {
                let data = response.data;
                // Asignar los valores de los campos del formulario con los datos del registro
                $('#editarModal').data('id', data.id);
                $('#editarTipo').val(data.tipo);
                $('#editarDescripcion').val(data.descripcion);
                $('#editarActivo').val(data.activo);
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    });

</script>
@endsection