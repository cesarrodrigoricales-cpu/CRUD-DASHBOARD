<?= $header ?>

<div class="row">
  <div class="col-md-12">
    <h5>Lista de Productos</h5>

    <a href="<?= base_url('productos/registrar') ?>" class="btn btn-sm btn-primary">
      Agregar
    </a>

    <table class="table mt-3">
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Proveedor ID</th>
          <th>Acciones</th>
        </tr>
      </thead>

      <tbody id="content-table">
        <?php foreach ($productos as $producto): ?>
          <tr>
            <td><?= $producto['id'] ?></td>
            <td><?= $producto['nombre'] ?></td>
            <td><?= $producto['descripcion'] ?></td>
            <td>S/ <?= $producto['precio'] ?></td>
            <td><?= $producto['stock'] ?></td>
            <td><?= $producto['proveedor_id'] ?></td>

            <td>
              <!-- Eliminación directa -->
              <a href="<?= base_url('/productos/eliminar/') . $producto['id'] ?>"
                 class="btn btn-sm btn-secondary">
                 Eliminar
              </a>

              <!-- Eliminación con confirmación -->
              <a href="#"
                 class="btn btn-sm btn-danger btn-eliminar"
                 data-idproducto="<?= $producto['id'] ?>"
                 data-nombre="<?= $producto['nombre'] ?>">
                 Eliminar
              </a>

              <a href="<?= base_url('/productos/editar/' . $producto['id']) ?>"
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

      const idproducto = event.target.getAttribute('data-idproducto');
      const nombre = event.target.getAttribute('data-nombre');

      if (!confirm("¿Desea eliminar el producto " + nombre + "?")) return;

      window.location.href = "<?= base_url('/productos/eliminar/') ?>" + idproducto;
    }

  });

});
</script>

<?= $footer ?>