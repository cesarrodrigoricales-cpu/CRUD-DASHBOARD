<?= $header ?>

<div class="row">
    <div class="col-md-12">
        <h5>Lista de Proveedores 2</h5>
        <button class="btn btn-primary btn-sm mb-2" id="btnNuevo">Nuevo Proveedor</button>

        <table class="table table-bordered" id="tablaProveedores">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Razón Social</th>
                    <th>Dirección</th>
                    <th>RUC</th>
                    <th>Teléfono</th>
                    <th>Representante</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal para crear/editar -->
<div class="modal" id="modalProveedor" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formProveedor">
        <div class="modal-header">
          <h5 class="modal-title">Proveedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <div class="mb-2">
            <label>Razón Social</label>
            <input type="text" name="razonsocial" id="razonsocial" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Dirección</label>
            <input type="text" name="direccion" id="direccion" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>RUC</label>
            <input type="text" name="ruc" id="ruc" class="form-control"minlength="13" maxlength="13" required>
          </div>
          <div class="mb-2">
            <label>Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control"minlength="9" maxlength="9"  required>
          </div>
          <div class="mb-2">
            <label>Representante</label>
            <input type="text" name="representante" id="representante" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $footer ?>

<script>
$(document).ready(function(){

    // Función para cargar tabla
    function cargarTabla() {
        $.getJSON('<?= base_url("proveedoresSin/listar") ?>', function(data){
            let html = '';
            data.forEach(p => {
                html += `<tr>
                    <td>${p.id}</td>
                    <td>${p.razonsocial}</td>
                    <td>${p.direccion}</td>
                    <td>${p.ruc}</td>
                    <td>${p.telefono}</td>
                    <td>${p.representante}</td>
                    <td>
                        <button class="btn btn-sm btn-info btnEditar" data-id="${p.id}">Editar</button>
                        <button class="btn btn-sm btn-danger btnEliminar" data-id="${p.id}">Eliminar</button>
                    </td>
                </tr>`;
            });
            $('#tablaProveedores tbody').html(html);
        });
    }

    cargarTabla();

    // Nuevo proveedor
    $('#btnNuevo').click(function(){
        $('#formProveedor')[0].reset();
        $('#id').val('');
        $('#modalProveedor').modal('show');
    });
    // Guardar/Actualizar con confirmación
    $('#formProveedor').submit(function(e){
      e.preventDefault();

      // Pregunta de confirmación con los datos
      let razonsocial = $('#razonsocial').val();
      let direccion   = $('#direccion').val();
      let ruc         = $('#ruc').val();
      let telefono    = $('#telefono').val();
      let representante = $('#representante').val();

      let mensaje = `¿Desea guardar este proveedor?\n\n` +
                  `Razón Social: ${razonsocial}\n` +
                  `Dirección: ${direccion}\n` +
                  `RUC: ${ruc}\n` +
                  `Teléfono: ${telefono}\n` +
                  `Representante: ${representante}`;

        if(confirm(mensaje)){
         let id = $('#id').val();
         let url = id ? '<?= base_url("proveedoresSin/actualizar") ?>' : '<?= base_url("proveedoresSin/registrar") ?>';
        
        $.post(url, $(this).serialize(), function(resp){
            $('#modalProveedor').modal('hide');
            cargarTabla();
            alert(resp.message);
        }, 'json');
      } else {
       alert('No se guardaron los datos.');
      }
    });
    // Editar
    $(document).on('click', '.btnEditar', function(){
        let id = $(this).data('id');
        $.getJSON('<?= base_url("proveedoresSin/listar") ?>', function(data){
            let p = data.find(x => x.id == id);
            $('#id').val(p.id);
            $('#razonsocial').val(p.razonsocial);
            $('#direccion').val(p.direccion);
            $('#ruc').val(p.ruc);
            $('#telefono').val(p.telefono);
            $('#representante').val(p.representante);
            $('#modalProveedor').modal('show');
        });
    });

    // Eliminar
    $(document).on('click', '.btnEliminar', function(){
        if(confirm('¿Eliminar proveedor?')){
            let id = $(this).data('id');
            $.post('<?= base_url("proveedoresSin/eliminar") ?>', {id:id}, function(resp){
                cargarTabla();
                alert(resp.message);
            }, 'json');
        }
    });

});
</script>