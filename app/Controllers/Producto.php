<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class Producto extends BaseController
{
    // LISTAR
    public function index(): string
    {
        $producto = new ProductoModel();

        $data = [
            'header'    => view('Partials/header'),
            'productos' => $producto->findAll(),
            'footer'    => view('Partials/footer'),
        ];

        return view("Modulos/productos/index", $data);
    }

    // FORM REGISTRAR
    public function create(): string
    {
        $data = [
            'header' => view('Partials/header'),
            'footer' => view('Partials/footer'),
        ];

        return view('Modulos/productos/registrar', $data);
    }

    // GUARDAR
    public function registrarProducto()
    {
        $producto = new ProductoModel();

        $producto->insert([
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
        ]);

        return redirect()->to('/productos');
    }

    // EDITAR (mostrar datos)
    public function editar($id)
    {
        $producto = new ProductoModel();

        $data = [
            'header'   => view('Partials/header'),
            'producto' => $producto->find($id),
            'footer'   => view('Partials/footer'),
        ];

        return view('Modulos/productos/actualizar', $data);
    }

    // ACTUALIZAR
    public function actualizar()
    {
        $producto = new ProductoModel();
        $id = $this->request->getPost('id');

        $producto->update($id, [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
        ]);

        return redirect()->to('/productos');
    }

    // ELIMINAR
    public function eliminar(int $id = null)
    {
        $producto = new ProductoModel();
        $producto->delete($id);

        return redirect()->to('/productos');
    }
}