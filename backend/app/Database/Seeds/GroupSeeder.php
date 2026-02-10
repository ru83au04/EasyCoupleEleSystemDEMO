<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\GroupModel;

class GroupSeeder extends Seeder
{
    public function run()
    {
        // 使用到的 model
        $groupModel = model(GroupModel::class);
        
        // NOTE: 設定與故障大分類
        $BaseGroups = [
            [
                'name' => 'setting',
                'parent_id' => null,
            ],
            [
                'name' => 'error',
                'parent_id' => null,
            ]
        ];
        $groupModel->insertBatch($BaseGroups);

        // NOTE: 控制與驅動中分類
        $settingGroup = [
            [
                'name' => 'control_setting',
                'parent_id' => $groupModel->where('name', 'setting')->first()->id
            ],
            [
                'name' => 'drive_setting',
                'parent_id' => $groupModel->where('name', 'setting')->first()->id
            ],
        ];
        $errorGroup = [
            [
                'name' => 'control_error',
                'parent_id' => $groupModel->where('name', 'error')->first()->id
            ],
            [
                'name' => 'drive_error',
                'parent_id' => $groupModel->where('name', 'error')->first()->id
            ],
        ];
        $groupModel->insertBatch(array_merge($settingGroup, $errorGroup));

        // NOTE: 設定與故障細分類
        $setting_sub_group = [
            [
                'name' => 'system',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'ocss',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'group',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'drive',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'doors',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'pos_ref',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'service',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'emerg',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'security',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'test',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'time',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'rei',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'speech',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'remote',
                'parent_id' => $groupModel->where('name', 'control_setting')->first()->id
            ],
            [
                'name' => 'contract',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ],
            [
                'name' => 'adjustment',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ],
            [
                'name' => 'brake',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ],
            [
                'name' => 'machine',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ],
            [
                'name' => 'profile',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ],
            [
                'name' => 'factory',
                'parent_id' => $groupModel->where('name', 'drive_setting')->first()->id
            ]
        ];
        $error_sub_group = [
            [
                'name' => 'operating_system',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'operational_control',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'motion_control',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'door_control',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'signaling',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'group',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'system',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'rescue',
                'parent_id' => $groupModel->where('name', 'control_error')->first()->id
            ],
            [
                'name' => 'information_events',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'self_commissioning_events',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'inverter_current_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'converter_current_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'voltage_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'brake_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'motion_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'temperature_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'state_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'task_overrun_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ],
            [
                'name' => 'communication_faults',
                'parent_id' => $groupModel->where('name', 'drive_error')->first()->id
            ]
        ];
        $groupModel->insertBatch(array_merge($setting_sub_group, $error_sub_group));        
    }
}
