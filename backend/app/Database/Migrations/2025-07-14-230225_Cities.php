<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Cities extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],            
        ]);
        
        $this->forge->addKey('id', true); // Primary Key
        $this->forge->createTable('cities', true);
        // 加入欄位註解
        $this->db->query("COMMENT ON COLUMN cities.id IS 'id編號';");
        $this->db->query("COMMENT ON COLUMN cities.name IS '城市名稱';");
        $this->db->query("COMMENT ON TABLE cities IS '台灣縣市資料表';");
    }

    public function down()
    {
        $this->forge->dropTable('cities', true);
    }
}
