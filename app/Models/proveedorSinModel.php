<?php

namespace App\Models;
use CodeIgniter\Model;

class ProveedorSinModel extends Model {

    protected $table = "proveedores_sin";      // Nombre de la tabla
    protected $primaryKey = "id";              // Clave primaria
    protected $returnType = "array";           // Devuelve un arreglo
    protected $allowedFields = [
        "razonsocial",
        "direccion",
        "ruc",
        "telefono",
        "representante",
        "created_at",
        "updated_at"
    ];

    // Campos de auditoría
    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";

    // Métodos integrados: findAll(), find(), insert(), delete(), update()

    // Método personalizado: ejemplo de búsqueda por RUC
    public function buscarPorRUC($ruc){
        return $this->where("ruc", $ruc)->first();
    }

    // Método personalizado: obtener todos los proveedores con algún filtro opcional
    public function obtenerProveedores($filtro = null){
        $builder = $this;
        if ($filtro) {
            $builder = $builder->like("razonsocial", $filtro);
        }
        return $builder->findAll();
    }
}