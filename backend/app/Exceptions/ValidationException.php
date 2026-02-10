<?php
namespace App\Exceptions;

class ValidationException extends AppException
{
    protected $httpCode = 422; // Unprocessable Entity
}