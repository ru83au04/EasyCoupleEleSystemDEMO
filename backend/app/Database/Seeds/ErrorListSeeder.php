<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\GroupModel;
use App\Models\ErrorListModel;

class ErrorListSeeder extends Seeder
{
    private $fileName = 'db_error_list.csv';

    public function run()
    {
        // 使用到的 model
        $groupModel = model(GroupModel::class);

        $fileSrv = service('fileSrv');
        $data = $fileSrv->transformCsv($this->fileName, false);
        $nowGroupId = 2;
        $dataArray = [];
        while($row = array_shift($data)){
            if(count(array_filter($row)) === 1) {
                try{
                    $group = $groupModel->where('name', strtolower($row[0]))->whereIn('parent_id', [5, 6])->first();
                    $nowGroupId = $group->id ?? 2;
                    continue;
                }catch(\Exception $e){
                    echo $e->getMessage();
                }
            }
            $dataArray[] = [
                'group_id' => $nowGroupId,
                'error_code' => $row[0] ?? 999,
                'error_message' => $row[1] ?? "",
                'note' => $row[3] ?? ""
            ];
        }
        
        // NOTE: 資料量較大需要使用批次存入 2025-08-31 Noah
        helper('seeder');
        insertBatchUseLoop($dataArray, ErrorListModel::class);
    }
}
