<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProveedoresSinSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'razonsocial'   => 'Proveedor Uno',
                'direccion'     => 'Av. Principal 123',
                'ruc'           => '20123456789',
                'telefono'      => '999111222',
                'representante' => 'Juan Pérez',
            ],
            [
                'razonsocial'   => 'Proveedor Dos',
                'direccion'     => 'Calle Secundaria 456',
                'ruc'           => '20123456780',
                'telefono'      => '999333444',
                'representante' => 'Ana Gómez',
            ],
            [
                'razonsocial'   => 'Proveedor Tres',
                'direccion'     => 'Jr. Comercio 789',
                'ruc'           => '20123456781',
                'telefono'      => '999555666',
                'representante' => 'Luis Ramírez',
            ]
        ];

        // Insertar datos en la tabla
        $this->db->table('proveedores_sin')->insertBatch($data);
    }
}