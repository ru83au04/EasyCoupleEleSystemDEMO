<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class ErrorCodeEntity extends Entity
{
    protected $extraData = [];
    protected $datamap = [
        'groupId' => 'group_id',
        'errorCode' => 'error_code',
        'errorMessage' => 'error_message'
    ];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id'            => 'integer',
        'group_id'      => 'integer',
        'level'         => 'string',
        'error_code'    => 'string',
        'error_message' => 'string',
        'note'          => 'string'
    ];
}
