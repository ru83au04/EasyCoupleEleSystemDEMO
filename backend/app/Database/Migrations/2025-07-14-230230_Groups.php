<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Groups extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('groups', true);
        // 加入欄位註解
        $this->db->query("COMMENT ON COLUMN groups.id IS 'id編號';");
        $this->db->query("COMMENT ON COLUMN groups.name IS '群組名稱';");
        $this->db->query("COMMENT ON COLUMN groups.parent_id IS '父群組編號';");
        $this->db->query("COMMENT ON TABLE groups IS '故障碼與設定分類群組資料表';");
        $this->db->query("ALTER Table groups ADD CONSTRAINT fk_parent_group FOREIGN KEY (parent_id) REFERENCES groups(id) ON DELETE CASCADE ON UPDATE CASCADE");
    }

    public function down()
    {
        $this->forge->dropTable('groups', true);
    }
}
