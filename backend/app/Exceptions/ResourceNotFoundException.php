<?php
namespace App\Exceptions;

class ResourceNotFoundException extends AppException
{
    protected $httpCode = 404;
}