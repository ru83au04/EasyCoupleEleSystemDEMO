<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Exceptions\BusinessException;
use App\Exceptions\ValidationException;
use App\Exceptions\ResourceNotFoundException;

use Throwable;

abstract class ApiBaseController extends ResourceController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->format = 'json';
    }

    protected function sendResponse($data, string $message = '', int $code = 200, string $status = 'success')
    {
        return $this->respond([
            'status'  => $status,
            'code'    => $code,
            'message' => $message,
            'data'    => $data
        ], $code);
    }

    protected function safeRun(callable $logic)
    {
        try {
            $data = $logic();
            return $this->sendResponse($data, '操作成功');
        } catch (ResourceNotFoundException $e) {
            log_message('error', $e->getMessage()); 
            return $this->sendResponse(null, $e->getMessage(), $e->getCode(), 'error');
        }catch (BusinessException $e) {
            log_message('error', $e->getMessage());
            return $this->sendResponse(null, $e->getMessage(), $e->getHttpCode(), 'error');
        } catch (ValidationException $e) {
            log_message('error', $e->getMessage());
            return $this->sendResponse(null, $e->getMessage(), $e->getHttpCode(), 'error');
        } catch (Throwable $e) {
            log_message('error', $e->getMessage());
            
            $msg = (env('CI_ENVIRONMENT') === 'development') ? $e->getMessage() : '系統發生錯誤';
            
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            
            return $this->sendResponse(null, $msg, $code, 'error');
        }
    }
}
?>