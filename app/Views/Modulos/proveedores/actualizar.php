<?= $header ?>
<div class="row">
  <div class="col-md-8">
    <h5>Actualizar proveedor</h5>

    <form action="<?= base_url('/proveedor/actualizar') ?>" method="post">

      <input type="hidden" name="id" value="<?= $proveedor['id'] ?>">

      <div class="mb-3">
        <label>Razón Social</label>
        <input type="text" class="form-control" name="razonsocial" value="<?= $proveedor['razonsocial'] ?>">
      </div>

      <div class="mb-3">
        <label>Dirección</label>
        <input type="text" class="form-control" name="direccion" value="<?= $proveedor['direccion'] ?>">
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>RUC</label>
          <input type="text" class="form-control" name="ruc" value="<?= $proveedor['ruc'] ?>">
        </div>

        <div class="col-md-6 mb-3">
          <label>Teléfono</label>
          <input type="text" class="form-control" name="telefono" value="<?= $proveedor['telefono'] ?>">
        </div>
      </div>

      <div class="mb-3">
        <label>Representante</label>
        <input type="text" class="form-control" name="representante" value="<?= $proveedor['representante'] ?>">
      </div>

      <button type="submit" class="btn btn-primary">Actualizar</button>
      <a href="<?= base_url('/proveedor') ?>" class="btn btn-secondary">Cancelar</a>

    </form>
  </div>
</div>
<?= $footer ?>