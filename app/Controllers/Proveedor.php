<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ProveedorModel;  

class Proveedor extends BaseController
{

  /**
   * Retorna la vista con los datos de proveedores
   */
  public function index(): string
  {
    $proveedor = new ProveedorModel();

    $data = [
      'header'      => view('Partials/header'),
      'proveedores' => $proveedor->findAll(),
      'footer'      => view('Partials/footer'),
    ];

    return view("Modulos/proveedores/index", $data);
  }
   
  /**
   * Retorna la vista de registro
   */
  public function create(): string
  {
    $data = [
      'header' => view('Partials/header'),
      'footer' => view('Partials/footer'),
    ];

    return view('Modulos/proveedores/registrar', $data);
  }

  /**
   * Almacena los datos en la tabla proveedores
   */
  public function registrarProveedor()
  {
    $proveedor = new ProveedorModel();

    $razonsocial   = $this->request->getPost('razonsocial');
    $direccion     = $this->request->getPost('direccion');
    $ruc           = $this->request->getPost('ruc');
    $telefono      = $this->request->getPost('telefono');
    $representante = $this->request->getPost('representante');

    $proveedor->insert([
      'razonsocial'   => $razonsocial,
      'direccion'     => $direccion,
      'ruc'           => $ruc,
      'telefono'      => $telefono,
      'representante' => $representante
    ]);

    return redirect()->to('/proveedor');
  }

  /**
   * Elimina un proveedor
   */
  public function eliminar(int $id = null)
  {
    $proveedor = new ProveedorModel();
    $proveedor->delete($id);

    return redirect()->to('/proveedor');
  }

}