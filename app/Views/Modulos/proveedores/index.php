<?= $header ?>
<div class="row">
  <div class="col-md-12">
    <h5>Lista de Proveedores</h5>

    <a href="<?= base_url('proveedor/registrar') ?>" class="btn btn-sm btn-primary">Agregar</a>
    
    <table class="table mt-3">
      <thead>
        <tr>
          <th>#</th>
          <th>Razón Social</th>
          <th>Dirección</th>
          <th>RUC</th>
          <th>Teléfono</th>
          <th>Representante</th>
          <th>Acciones</th>
        </tr>
      </thead>  

      <tbody id="content-table">
        <?php foreach ($proveedores as $proveedor): ?>
          <tr>
            <td><?= $proveedor['id'] ?></td>
            <td><?= $proveedor['razonsocial'] ?></td>
            <td><?= $proveedor['direccion'] ?></td>
            <td><?= $proveedor['ruc'] ?></td>
            <td><?= $proveedor['telefono'] ?></td>
            <td><?= $proveedor['representante'] ?></td>
            <td>
              
              <!-- Eliminación directa -->
              <a href="<?= base_url('/proveedor/eliminar/') . $proveedor['id'] ?>" 
                 class="btn btn-sm">Eliminar</a>

              <!-- Eliminación con confirmación -->
              <a href="#" 
                 class="btn btn-sm btn-danger btn-eliminar"
                 data-idproveedor="<?= $proveedor['id'] ?>"
                 data-nombre="<?= $proveedor['razonsocial'] ?>">
                 Eliminar
              </a>

              <!-- Editar -->
              <a href="<?= base_url('/proveedor/editar/') . $proveedor['id'] ?>" 
                 class="btn btn-sm btn-info">
                 Editar
              </a>

            </td>
          </tr>     
        <?php endforeach; ?>
      </tbody>
    </table>
      
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

  const datatable = document.querySelector("#content-table");

  datatable.addEventListener("click", function(event) {

    if (event.target.classList.contains('btn-eliminar')) {

      const idproveedor = event.target.getAttribute('data-idproveedor');
      const nombre = event.target.getAttribute('data-nombre');

      if (!confirm("¿Desea eliminar el proveedor: " + nombre + "?")) return;

      window.location.href = "<?= base_url('/proveedor/eliminar/') ?>" + idproveedor;
    }

  });

});
</script>

<?= $footer ?>