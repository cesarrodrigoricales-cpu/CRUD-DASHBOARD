<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ClienteModel;  

class Cliente extends BaseController
{
  // LISTAR
  public function index(): string
  {
    $cliente = new ClienteModel();

    $data = [
      'header'   => view('Partials/header'),
      'clientes' => $cliente->findAll(),
      'footer'   => view('Partials/footer'),
    ];

    return view("Modulos/clientes/index", $data);
  }

  // FORM REGISTRAR
  public function create(): string
  {
    $data = [
      'header' => view('Partials/header'),
      'footer' => view('Partials/footer'),
    ];

    return view('Modulos/clientes/registrar', $data);
  }

  // GUARDAR
  public function registrarCliente()
  {
    $cliente = new ClienteModel();

    $cliente->insert([
      'apellidos' => $this->request->getPost('apellidos'),
      'nombres'   => $this->request->getPost('nombres'),
      'dni'       => $this->request->getPost('dni'),
      'telefono'  => $this->request->getPost('telefono')
    ]);

    return redirect()->to('/clientes');
  }

  // EDITAR (mostrar datos)
  public function editar($id)
  {
    $cliente = new ClienteModel();

    $data = [
      'header'  => view('Partials/header'),
      'cliente' => $cliente->find($id),
      'footer'  => view('Partials/footer'),
    ];

    return view('Modulos/clientes/actualizar', $data);
  }

  // ACTUALIZAR
  public function actualizar()
  {
    $cliente = new ClienteModel();
    $id = $this->request->getPost('id');

    $cliente->update($id, [
      'apellidos' => $this->request->getPost('apellidos'),
      'nombres'   => $this->request->getPost('nombres'),
      'dni'       => $this->request->getPost('dni'),
      'telefono'  => $this->request->getPost('telefono')
    ]);

    return redirect()->to('/clientes');
  }

  // ELIMINAR
  public function eliminar(int $id = null)
  {
    $cliente = new ClienteModel();
    $cliente->delete($id);

    return redirect()->to('/clientes');
  }
}