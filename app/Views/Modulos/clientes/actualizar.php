<?= $header ?>
<div class="row">
 <div class="col-md-12">
  <h5>Actualizar Cliente</h5>

  <form action="<?= base_url('/clientes/actualizar') ?>" method="post">

    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    <div class="form-group">
      <label>Apellidos</label>
      <input type="text" class="form-control" name="apellidos" value="<?= $cliente['apellidos'] ?>" required>
    </div>

    <div class="form-group">
      <label>Nombres</label>
      <input type="text" class="form-control" name="nombres" value="<?= $cliente['nombres'] ?>" required>
    </div>

    <div class="form-group">
      <label>DNI</label>
      <input type="text" class="form-control" name="dni" value="<?= $cliente['dni'] ?>" maxlength="8" required>
    </div>

    <div class="form-group">
      <label>Teléfono</label>
      <input type="text" class="form-control" name="telefono" value="<?= $cliente['telefono'] ?>" maxlength="9" required>
    </div>

    <br>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="<?= base_url('/clientes') ?>" class="btn btn-secondary">Cancelar</a>

  </form>
 </div>
</div>
<?= $footer ?>