<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldsToSectores extends Migration
{
    public function up()
    {
        $fields = [
            'tipo_sector' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'area_hectareas' => [
                'type' => 'NUMERIC',
                'constraint' => '10,2',
                'null' => true,
                'default' => null,
            ],
            'ubicacion' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'descripcion' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'is_active' => [
                'type' => 'SMALLINT',
                'null' => false,
                'default' => 1,
            ],
            'ultima_labor' => [
                'type' => 'TIMESTAMP',
                'null' => true,
                'default' => null,
            ],
        ];

        $this->forge->addColumn('sectores', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('sectores', [
            'tipo_sector', 'area_hectareas', 'ubicacion', 'descripcion', 'is_active', 'ultima_labor'
        ]);
    }
}
