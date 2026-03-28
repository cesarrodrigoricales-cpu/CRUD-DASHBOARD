<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ProveedorSinModel;

class ProveedoresSin extends BaseController
{
    // Vista principal
    public function index(): string
    {
        $data = [
            'header' => view('Partials/header'),
            'footer' => view('Partials/footer')
        ];

        return view("Modulos/proveedoresSin/index", $data);
    }

    // Devuelve todos los proveedores en JSON (para AJAX)
    public function getProveedoresSin()
    {
        $model = new ProveedorSinModel();
        return $this->response->setJSON($model->findAll());
    }

    // Registrar proveedor (AJAX)
    public function registrarProveedorSin()
    {
        $model = new ProveedorSinModel();

        $model->insert([
            'razonsocial'   => $this->request->getPost('razonsocial'),
            'direccion'     => $this->request->getPost('direccion'),
            'ruc'           => $this->request->getPost('ruc'),
            'telefono'      => $this->request->getPost('telefono'),
            'representante' => $this->request->getPost('representante')
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Registrado correctamente']);
    }

    // Actualizar proveedor (AJAX)
    public function actualizar()
    {
        $model = new ProveedorSinModel();
        $id = $this->request->getPost('id');

        $model->update($id, [
            'razonsocial'   => $this->request->getPost('razonsocial'),
            'direccion'     => $this->request->getPost('direccion'),
            'ruc'           => $this->request->getPost('ruc'),
            'telefono'      => $this->request->getPost('telefono'),
            'representante' => $this->request->getPost('representante'),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Actualizado correctamente']);
    }

    // Eliminar proveedor (AJAX)
    public function eliminar()
    {
        $id = $this->request->getPost('id');
        $model = new ProveedorSinModel();
        $model->delete($id);

        return $this->response->setJSON(['success' => true, 'message' => 'Eliminado correctamente']);
    }
}