<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductosSeeder extends Seeder
{
    public function run()
    {
        $productos = [
            [
                "nombre"      => "Laptop HP 15",
                "descripcion" => "Laptop 15 pulgadas, Intel Core i5, 8GB RAM",
                "precio"      => 2499.99,
                "stock"       => 10,
                "proveedor_id"=> 1
            ],
            [
                "nombre"      => "Monitor Samsung 24\"",
                "descripcion" => "Monitor Full HD 24 pulgadas",
                "precio"      => 799.90,
                "stock"       => 15,
                "proveedor_id"=> 1
            ],
            [
                "nombre"      => "Teclado Mecánico",
                "descripcion" => "Teclado mecánico RGB USB",
                "precio"      => 149.50,
                "stock"       => 30,
                "proveedor_id"=> 2
            ],
            [
                "nombre"      => "Mouse Inalámbrico",
                "descripcion" => "Mouse inalámbrico 2.4GHz",
                "precio"      => 59.90,
                "stock"       => 50,
                "proveedor_id"=> 2
            ],
            [
                "nombre"      => "Auriculares Bluetooth",
                "descripcion" => "Auriculares over-ear con cancelación de ruido",
                "precio"      => 299.00,
                "stock"       => 20,
                "proveedor_id"=> 1
            ],
        ];

        $this->db->table("productos")->insertBatch($productos);
    }
}