<?php

namespace App\Controllers\Api;

use App\Libraries\Services\ErrorCodeService;
use App\Controllers\ApiBaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;

class ErrorCodeController extends ApiBaseController
{
    /**
     * @var IncomingRequest
     */
    protected $request;
    protected ErrorCodeService $errorCodeService;

    public function __construct()
    {
        $this->errorCodeService = service('errorCodeSrv');
    }
    /**
     * Noah 2025-12-14
     * 顯示錯誤代碼列表頁面
     * @return ResponseInterface
     */
    public function index(): ResponseInterface
    {
        return $this->safeRun(function() {
            return $data = $this->errorCodeService->index();
        });
    }
    
    /**
     * 顯示特定錯誤代碼的詳細資訊，包含相關技術文章
     */
    // public function show($id)
    // {
    //     $error_details = $this->errorListModel->find($id);
    //     if(!$error_details){
    //         return $this->failNotFound('Error not found');
    //     }

    //     $results = $this->knowledgeSharingModel
    //         ->select('
    //             ks.id AS article_id, 
    //             ks.title AS article_title, 
    //             el_all.error_code AS relation_error_code,
    //             ds.symbol AS relation_setting_symbol
    //         ')
    //         ->from('knowledge_sharings ks')
    //         // 先搜索所有包含該 error_code的技術文章
    //         ->join('knowledge_sharings_errors kse', 'kse.knowledge_sharing_id = ks.id', 'left')
    //         ->where('kse.error_id', $id)
    //         // 再將這些技術文章的所有 error_code 與 default_setting 都找出來
    //         ->join('knowledge_sharings_errors kse_all', 'kse_all.knowledge_sharing_id = ks.id', 'left')
    //         ->join('error_list el_all', 'el_all.id = kse_all.error_id', 'left')
    //         ->join('knowledge_sharings_settings kss', 'kss.knowledge_sharing_id = ks.id', 'left')
    //         ->join('default_settings ds', 'ds.id = kss.default_setting_id', 'left')
    //         ->findAll();

    //     $related_articles = [];

    //     foreach ($results as $row) {
    //         $article_id = $row['article_id'];
            
    //         // 如果文章 ID 尚未被處理，則建立新的文章結構
    //         if (!isset($related_articles[$article_id])) {
    //             $related_articles[$article_id] = [
    //                 'id' => $row['article_id'],
    //                 'title' => $row['article_title'],
    //                 'shared_error_codes' => [],
    //                 'shared_setting_symbols' => [],
    //             ];
    //         }

    //         // 收集所有相關聯的錯誤 ID (去重)
    //         if ($row['relation_error_code'] !== null && !in_array($row['relation_error_code'], $related_articles[$article_id]['shared_error_codes'])) {
    //              $related_articles[$article_id]['shared_error_codes'][] = $row['relation_error_code'];
    //         }

    //         // 收集所有相關聯的設定 ID (去重)
    //         if ($row['relation_setting_symbol'] !== null && !in_array($row['relation_setting_symbol'], $related_articles[$article_id]['shared_setting_symbols'])) {
    //              $related_articles[$article_id]['shared_setting_symbols'][] = $row['relation_setting_symbol'];
    //         }
    //     }

    //     $response = [
    //         'error_details' => $error_details,
    //         'related_articles' => array_values($related_articles), // 將關聯陣列轉換回索引陣列
    //     ];

    //     return $this->respond($response);
    // }
}
