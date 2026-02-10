<?php
namespace App\Exceptions;

class BusinessException extends AppException
{
    protected $httpCode = 409; // Conflict (或是 400)
}