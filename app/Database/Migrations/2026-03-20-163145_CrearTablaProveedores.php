<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearTablaProveedores extends Migration
{
    public function up()
    {
        $this->forge->addField([
            "id" => [
                "type"           => "INT",
                "constraint"     => 11,
                "unsigned"       => true,
                "auto_increment" => true
            ],
            "razonsocial" => [
                "type"       => "VARCHAR",
                "constraint" => 150,
            ],
            "direccion" => [
                "type"       => "VARCHAR",
                "constraint" => 150,
            ],
            "ruc" => [
                "type"       => "CHAR",
                "constraint" => 11,
            ],
            "telefono" => [
                "type"       => "CHAR",
                "constraint" => 9,
            ],
            "representante" => [
                "type"       => "VARCHAR",
                "constraint" => 50,
            ]
        ]);

        // Clave primaria
        $this->forge->addPrimaryKey("id");

        // RUC único (recomendado)
        $this->forge->addUniqueKey("ruc");

        // Crear tabla
        $this->forge->createTable("proveedores");
    }

    public function down()
    {
        $this->forge->dropTable("proveedores");
    }
}