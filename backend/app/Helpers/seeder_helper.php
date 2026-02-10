<?php

/**
 * 批次插入資料的 Helper 函數
 */
if (!function_exists('insertBatchUseLoop')) {
    function insertBatchUseLoop($dataArray, $model, $size = 200): string
    {
        $modelInstance = model($model);
        $batchSize = $size;
        $totalRecords = count($dataArray);
        $numBatches = ceil($totalRecords / $batchSize);

        for ($i = 0; $i < $numBatches; $i++) {
            // 從大陣列中取出一個小批次
            $batchData = array_slice($dataArray, $i * $batchSize, $batchSize);

            // 檢查是否有資料可以插入
            if (empty($batchData)) {
                continue;
            }

            try {
                $modelInstance->insertBatch($batchData);
            } catch (\Exception $e) {
                return "批次處理失敗";
            }
        }

        return "批次處理完成";
    }
}