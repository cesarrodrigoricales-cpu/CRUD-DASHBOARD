<?= $header ?>
<div class="row">
 <div class="col-md-12">
  <h5>Registro de nuevos productos</h5>

  <form action="<?= base_url('/productos/guardar') ?>" method="post" id="form-productos" autocomplete="off">

   <div class="form_group">
    <label for="nombre">Nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre" required>
   </div>

   <div class="form_group">
    <label for="descripcion">Descripción</label>
    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
   </div>

   <div class="form_group">
    <label for="precio">Precio</label>
    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
   </div>

   <div class="form_group">
    <label for="stock">Stock</label>
    <input type="number" class="form-control" id="stock" name="stock" min="0" required>
   </div>

   <br>
   <button type="submit" class="btn btn-primary">Registrar</button>
   <button type="reset" class="btn btn-outline-secondary">Cancelar</button>

  </form>

  <script>
    document.addEventListener("DOMContentLoaded", () => {

      const formulario = document.querySelector("#form-productos")

      formulario.addEventListener("submit", function(event) {

        if(confirm("¿Registramos este producto?")){ return; }
         formulario.submit()
      })
    })
  </script>
 </div>
</div>
<?= $footer ?>