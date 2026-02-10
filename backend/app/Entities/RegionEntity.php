<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class RegionEntity extends Entity
{
    protected $datamap = [
        'cityId' => 'city_id',
    ];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id'          => 'integer',
        'name'        => 'string',
        'city_id'     => 'integer',
    ];
}
