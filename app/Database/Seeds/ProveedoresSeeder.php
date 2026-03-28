<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProveedoresSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                "razonsocial"   => "Distribuidora Lima SAC",
                "direccion"     => "Av. Perú 123",
                "ruc"           => "20123456789",
                "telefono"      => "987654321",
                "representante" => "Juan Pérez"
            ],
            [
                "razonsocial"   => "Comercial Andina SRL",
                "direccion"     => "Jr. Cusco 456",
                "ruc"           => "20987654321",
                "telefono"      => "912345678",
                "representante" => "María Gómez"
            ],
            [
                "razonsocial"   => "Importaciones del Norte",
                "direccion"     => "Av. Norte 789",
                "ruc"           => "20456789123",
                "telefono"      => "956111222",
                "representante" => "Carlos Ruiz"
            ]
        ];

        $this->db->table("proveedores")->insertBatch($data);
    }
}