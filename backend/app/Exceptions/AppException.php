<?php
namespace App\Exceptions;

use RuntimeException;

class AppException extends RuntimeException
{
    protected $httpCode = 400;
    protected $errorCode = 'ERROR';
    protected $errors = [];

    public function __construct(string $message, string $errorCode = 'ERROR', int $httpCode = 400, array $errors = [])
    {
        parent::__construct($message);
        $this->errorCode = $errorCode;
        $this->errors = $errors;
        $this->httpCode = $httpCode;
    }

    public function getHttpCode() { return $this->httpCode; }
    public function getErrorCode() { return $this->errorCode; }
    public function getErrors() { return $this->errors; }
}