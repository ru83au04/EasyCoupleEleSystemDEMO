<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Regions extends Migration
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
            'city_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
        ]);
        
        $this->forge->addKey('id', true); // Primary Key
        $this->forge->addForeignKey('city_id', 'cities', 'id', 'CASCADE', 'CASCADE', 'city_id_foreign');
        $this->forge->createTable('regions', true);
        // 加入欄位註解
        $this->db->query("COMMENT ON COLUMN regions.id IS 'id編號';");
        $this->db->query("COMMENT ON COLUMN regions.name IS '地區名稱';");
        $this->db->query("COMMENT ON COLUMN regions.city_id IS '城市id';");
        $this->db->query("COMMENT ON TABLE regions IS '台灣各行政區資料表';");
    }

    public function down()
    {
        $this->forge->dropForeignKey('regions', 'city_id_foreign');
        $this->forge->dropTable('regions', true);
    }
}
