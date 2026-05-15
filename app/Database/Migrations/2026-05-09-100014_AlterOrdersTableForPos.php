<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterOrdersTableForPos extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('orders', [
            'table_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
        ]);
        
        $this->forge->addColumn('orders', [
            'payment_method' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'tunai',
                'after'      => 'total_amount'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'payment_method');
        $this->forge->modifyColumn('orders', [
            'table_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
        ]);
    }
}
