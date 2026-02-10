<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ErrorList extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TYPE error_level_enum AS ENUM ('I', 'W', 'F', 'E')");
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'group_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'level' => [
                'type' => 'error_level_enum',
                'default' => 'W',
                'null' => false,
            ],
            'error_code' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'error_message' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'note' => [
                'type' => 'TEXT',
                'null' => true,
            ]
        ]);
        
        $this->forge->addKey('id', true);
        // TODO: 需確認會重複的 index使用方式
        $this->forge->addKey('number');
        $this->forge->addKey('level');
        $this->forge->addForeignKey('group_id', 'groups', 'id', 'CASCADE', 'CASCADE', 'error_list_group_id_foreign');
        $this->forge->createTable('error_list', true);
        // 加入欄位註解
        $this->db->query("COMMENT ON COLUMN error_list.id IS 'id編號';");
        $this->db->query("COMMENT ON COLUMN error_list.group_id IS '群組ID';");
        $this->db->query("COMMENT ON COLUMN error_list.level IS '故障等級';");
        $this->db->query("COMMENT ON COLUMN error_list.error_code IS '故障代碼';");
        $this->db->query("COMMENT ON COLUMN error_list.error_message IS '故障訊息';");
        $this->db->query("COMMENT ON COLUMN error_list.note IS '建議查修方向';");
        $this->db->query("COMMENT ON TABLE error_list IS '故障碼資料表';");
    }

    public function down()
    {
        $this->forge->dropForeignKey('error_list', 'error_list_group_id_foreign');
        $this->forge->dropTable('error_list', true);
        $this->db->query("DROP TYPE IF EXISTS error_level_enum");
    }
}
