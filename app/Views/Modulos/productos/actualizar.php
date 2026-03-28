<?= $header ?>
<div class="row">
 <div class="col-md-12">
  <h5>Actualizar Producto</h5>

  <form action="<?= base_url('/productos/actualizar') ?>" method="post">

    <input type="hidden" name="id" value="<?= $producto['id'] ?>">

    <div class="form-group">
      <label>Nombre</label>
      <input type="text" class="form-control" name="nombre" value="<?= $producto['nombre'] ?>" required>
    </div>

    <div class="form-group">
      <label>Descripción</label>
      <textarea class="form-control" name="descripcion" rows="3"><?= $producto['descripcion'] ?></textarea>
    </div>

    <div class="form-group">
      <label>Precio</label>
      <input type="number" class="form-control" name="precio" value="<?= $producto['precio'] ?>" step="0.01" min="0" required>
    </div>

    <div class="form-group">
      <label>Stock</label>
      <input type="number" class="form-control" name="stock" value="<?= $producto['stock'] ?>" min="0" required>
    </div>

    <br>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="<?= base_url('/productos') ?>" class="btn btn-secondary">Cancelar</a>

  </form>
 </div>
</div>
<?= $footer ?>