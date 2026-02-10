<?php
namespace App\Libraries\Services;

use CodeIgniter\Config\BaseService;
use App\Models\ErrorListModel;
use App\Models\GroupModel;
use App\DTOs\ErrorList\ErrorCodeIndexResponse;

class ErrorCodeService extends BaseService
{
    protected ErrorListModel $errorListModel;
    protected GroupModel $groupModel;


    /**
     * Noah 2025-12-14
     * 建構式，建立所需要使用的 model
     */
    public function __construct()
    {
        $this->errorListModel = model(ErrorListModel::class);
        $this->groupModel = model(GroupModel::class);
        helper('translate');
    }

    /**
     * Noah 2025-12-14
     * 取得錯誤代碼列表與群組資料
     * @return ErrorCodeIndexResponse
     */
    public function index()
    {
        $groupsArray = translateGroupsName($this->category($this->groupModel->getErrorCodeGroup()));
        $errorsArray = translateGroupsName($this->category($this->errorListModel->getAllErrors()));
        
        return ErrorCodeIndexResponse::fromArray($groupsArray, $errorsArray);
    }

    private function category(array $errors): array
    {
        return array_map(function ($error){
            $error['parentGroup'] = (int)$error['parentId'] === 5 ? 'control' : 'drive';
            return $error;
        }, $errors);
    }
}