<?php

namespace App\Controllers\Api;

use App\Controllers\ApiBaseController;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\Services\AuthService;
use RuntimeException;

class AuthController extends ApiBaseController
{
    /**
     * @var IncomingRequest
     */
    protected $request;
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = service('authSrv');
    }

    /**
     * 使用者登入
     */
    public function login(): ResponseInterface
    {
        return $this->safeRun(function() {            
            $jsonData = $this->request->getJSON();
            
            $submitData = $jsonData->submitData ?? null;
            $email = $submitData->email ?? '';
            $password = $submitData->password ?? '';
            $userData = $this->authService->login(['email' => $email, 'password' => $password]);
            auth('session')->logout();

            return [
                'user'  => [
                    'id'    => $userData['user']->id,
                    'username' => $userData['user']->username,
                    'company' => $userData['user']->company,
                    'phone' => $userData['user']->phone,
                    'realName' => $userData['user']->realName,
                    'employeeNumber' => $userData['user']->employeeNumber,
                    'email' => $userData['user']->email,
                    'groups' => $userData['user']->getGroups(),
                    'permissions' => $userData['user']->getPermissions()
                ],
                'token' => $userData['token']
            ];
        });
    }

    /**
     * 使用者登出
     */
    public function logout(): ResponseInterface
    {
        return $this->safeRun(function() {
            $this->authService->logout();
        });
    }
    /**
     * 回傳使用者資訊
     */
    public function me(): ResponseInterface
    {
        return $this->safeRun(function() {
            $user = $this->authService->me();
            return [
                'user'  => [
                    'id'    => $user->id,
                    'username' => $user->username,
                    'company' => $user->company,
                    'phone' => $user->phone,
                    'realName' => $user->realName,
                    'employeeNumber' => $user->employeeNumber,
                    'email' => $user->email,
                    'groups' => $user->getGroups(),
                    'permissions' => $user->getPermissions()
                ]
            ];
        });
    }

    // TODO: 待完成後續功能
    /**
     * 刷新 Token
     */
    public function refresh(): ResponseInterface
    {
        return $this->safeRun(function() {
            $user = auth()->user();
            
            if (!$user) {
                throw new RuntimeException('User not authenticated', 401);
            }
    
            // 撤銷舊 token
            $user->revokeAllAccessTokens();
            
            // 生成新 token
            $newToken = $user->generateAccessToken('easycouple-ele-system');
    
            return [
                'message' => 'Token refreshed successfully',
                'token' => $newToken->raw_token,
                'expires_at' => $newToken->expires_at,
            ];
        });
    }
}