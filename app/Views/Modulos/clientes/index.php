<?= $header ?>
<div class="row">
  <div class="col-md-12">
    <h5>Lista de Clientes</h5>

    <a href="<?= base_url('clientes/registrar') ?>" class="btn btn-sm btn-primary">Agregar</a>
    
      <table class="table mt-3">
      <thead>
        <tr>
        <th>#</th>
        <th>APELLIDOS</th>
        <th>nombres</th>
        <th>DNI</th>
        <th>Telefono</th>
        </tr>
      </thead>  

       <tbody id="content-table">
        <?php foreach ($clientes as $cliente): ?>
           <tr>
             <td><?= $cliente['id'] ?></td>
             <td><?= $cliente['apellidos'] ?></td>
             <td><?= $cliente['nombres'] ?></td>
             <td><?= $cliente['dni'] ?></td>
             <td><?= $cliente['telefono'] ?></td>
             <td>
             <!-- Eliminacion directa -->
               <a href="<?= base_url('/clientes/eliminar/') ?><?=$cliente['id']?>" class="btn btn-sm ">Eliminar</a>
             <!-- Elminacion previa confirmacion -->
               <a href="#" class="btn btn-sm btn-danger btn-eliminar" data-idcliente="<?= $cliente['id']?>" data-nombre = "<?= $cliente['nombres']?>" >Eliminar</a>
               <a href="<?= base_url('/clientes/editar/' . $cliente['id']) ?>" class="btn btn-sm btn-info">Editar</a>
              </td>
            </tr>    
        <?php endforeach; ?>
       </tbody>
      </table>
      
  </div>
</div>

<script>
 document.addEventListener("DOMContentLoaded",() =>{
  //referencia 
  const datatable = document.querySelector("#content-table")
  
  //Eventos (en todo el cuerpo de la tabla)
  datatable.addEventListener("click", function(event) {
     
    //detectar los botones Eliminacion
    if(event.target.classList.contains('btn-eliminar')){
     const idcliente = event.target.getAttribute('data-idcliente')
     const nombres = event.target.getAttribute('data-nombre')
     
      if(!confirm("¿Desea elminar el registro de " + nombres + "?")) return;
      

      //procedere a eliminar
      window.location.href = "<?= base_url('/clientes/eliminar/') ?>" + idcliente
    }

  })

 })
</script>


<?= $footer ?>