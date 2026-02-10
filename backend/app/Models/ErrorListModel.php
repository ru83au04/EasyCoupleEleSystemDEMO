<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\ErrorCodeEntity;

class ErrorListModel extends Model
{
    protected $table            = 'error_list';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ErrorCodeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'group_id',
        'level',
        'error_code',
        'error_message',
        'note'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // TODO: 若要開放前、後台設定，需要設定驗證邏輯
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getAllErrors(): array
    {
        return $this->select('error_list.*, groups.name AS groupName, groups.parent_id AS parentId')
            ->join('groups', 'error_list.group_id = groups.id')
            ->asArray()
            ->findAll();
    }
}
