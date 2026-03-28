<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearTablaProveedoresSin extends Migration
{
    public function up()
    {
        // Crear la tabla proveedores_sin
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'razonsocial' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false
            ],
            'direccion' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'ruc' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false
            ],
            'telefono' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true
            ],
            'representante' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ]
        ]);

        $this->forge->addKey('id', true); // Primary key
        $this->forge->addUniqueKey('ruc'); // RUC único
        $this->forge->createTable('proveedores_sin');
    }

    public function down()
    {
        // Eliminar la tabla si hacemos rollback
        $this->forge->dropTable('proveedores_sin');
    }
}