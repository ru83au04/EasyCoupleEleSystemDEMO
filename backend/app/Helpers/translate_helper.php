<?php
use Config\Translate;

if (!function_exists('translateGroupsName')) {
    /**
     * Noah 2025-12-14
     * Noah 2025-12-30 移至 Helper
     * 將群組名稱進行翻譯
     * @param array $data
     * @return array
     */
    function translateGroupsName(array $data): array
    {
        $translate = new Translate();
        $groupsMapping = $translate->groups;
        return array_map(function ($targetArray) use ($groupsMapping) {
            $targetArray['groupName'] = $groupsMapping[trim($targetArray['groupName'])] ?? $targetArray['groupName'];
            return $targetArray;
        }, $data);
    }
}

if(!function_exists('translateRepairStatus')) {
    /** 
     * Noah 2025-12-31
     * 對維修狀態翻譯
     */
    function translateRepairStatus(array $data): array
    {
        $translate = new Translate();
        $repairStatus = $translate->repairStatus;
        return array_map(function ($targetArray) use ($repairStatus) {
            $targetArray['status'] = $repairStatus[trim($targetArray['status'])] ?? $targetArray['status'];
            return $targetArray;
        }, $data);
    }
}