<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearTablaProductos extends Migration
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
            "nombre" => [
                "type"       => "VARCHAR",
                "constraint" => 100,
                "null"       => false
            ],
            "descripcion" => [
                "type" => "TEXT",
                "null" => true
            ],
            "precio" => [
                "type"       => "DECIMAL",
                "constraint" => "10,2",
                "null"       => false
            ],
            "stock" => [
                "type"       => "INT",
                "constraint" => 11,
                "null"       => false,
                "default"    => 0
            ],
            "proveedor_id" => [
                "type"     => "INT",
                "constraint" => 11,
                "unsigned" => true,
                "null"     => true
            ]
        ]);

        $this->forge->addPrimaryKey("id");

        $this->forge->addForeignKey("proveedor_id", "proveedores", "id", "SET NULL", "CASCADE");

        $this->forge->createTable("productos");
    }

    public function down()
    {
        $this->forge->dropTable("productos");
    }
}