<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ProveedorModel;  

class Proveedor extends BaseController
{
  public function index(): string
  {
    $model = new ProveedorModel();

    $data = [
      'header'      => view('Partials/header'),
      'proveedores' => $model->findAll(),
      'footer'      => view('Partials/footer'),
    ];

    return view("Modulos/proveedores/index", $data);
  }
   
  public function create(): string
  {
    $data = [
      'header' => view('Partials/header'),
      'footer' => view('Partials/footer'),
    ];

    return view('Modulos/proveedores/registrar', $data);
  }

  public function registrarProveedor()
  {
    $model = new ProveedorModel();

    $model->insert([
      'razonsocial'   => $this->request->getPost('razonsocial'),
      'direccion'     => $this->request->getPost('direccion'),
      'ruc'           => $this->request->getPost('ruc'),
      'telefono'      => $this->request->getPost('telefono'),
      'representante' => $this->request->getPost('representante')
    ]);

    return redirect()->to('/proveedores');
  }

  public function eliminar($id)
  { 
    $model = new ProveedorModel();
    $model->delete($id);

    return redirect()->to('/proveedores');
  }

  public function editar($id)
  {
    $model = new ProveedorModel();

    $data = [
      'header'     => view('Partials/header'),
      'proveedor'  => $model->find($id),
      'footer'     => view('Partials/footer'),
    ];

    return view('Modulos/proveedores/actualizar', $data);
  }

  public function actualizar()
  {
    $model = new ProveedorModel();
    $id = $this->request->getPost('id');

    $model->update($id, [
      'razonsocial'   => $this->request->getPost('razonsocial'),
      'direccion'     => $this->request->getPost('direccion'),
      'ruc'           => $this->request->getPost('ruc'),
      'telefono'      => $this->request->getPost('telefono'),
      'representante' => $this->request->getPost('representante'),
    ]);

    return redirect()->to('/proveedores');
  }
} 