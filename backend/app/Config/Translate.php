<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Translate extends BaseConfig
{
    public array $groups = [
        'operating_system' => '操作系統',
        'operational_control' => '操作控制子系統',
        'motion_control' => '驅動控制子系統',
        'door_control' => '門控制子系統',
        'signaling' => '訊號子系統',
        'group' => '群控',
        'system' => '系統',
        'rescue' => '救援',
        'information_events' => '訊息事件',
        'self_commissioning_events' => '自我調試事件',
        'inverter_current_faults' => '逆變器電流故障',
        'converter_current_faults' => '整流器電流故障',
        'voltage_faults' => '電壓故障',
        'brake_faults' => '煞車故障',
        'motion_faults' => '驅動故障',
        'temperature_faults' => '溫度故障',
        'state_faults' => '狀態故障',
        'task_overrun_faults' => '工作超負荷故障',
        'communication_faults' => '通訊故障',
        'control_error' => 'GECB',
        'drive_error' => 'GDCB',
    ];

    public array $repairStatus = [
        'complete' => '已完成',
        'pending' => '待處理',
        'progress' => '維修中',
    ];
}