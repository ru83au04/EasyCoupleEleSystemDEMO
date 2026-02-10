<?php
namespace App\Utils;

use App\Exceptions\BusinessException;
use App\Exceptions\ResourceNotFoundException;
use App\Exceptions\ValidationException;

class Assert {
    public static function found($data, $msg) {
        if (!$data) throw new ResourceNotFoundException($msg, 'RESOURCE_NOT_FOUND', 404);
    }
    
    public static function isTrue($condition, $msg) {
        if (!$condition) throw new BusinessException($msg, 'BUSINESS_ERROR', 400);
    }

    public static function validate($isValid, $msg) {
        if (!$isValid) throw new ValidationException($msg, 'VALIDATION_ERROR', 422);
    }
}