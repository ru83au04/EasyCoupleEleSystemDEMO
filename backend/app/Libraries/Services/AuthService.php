<?php
namespace App\Libraries\Services;

use CodeIgniter\Config\BaseService;
use App\Models\CustomUserModel;
use App\Entities\User;
use App\Utils\Assert;


class AuthService extends BaseService
{
    protected CustomUserModel $userModel;
    /**
     * 建構式，建立所需要使用的 model
     */
    public function __construct()
    {
        $this->userModel = model(CustomUserModel::class);
    }

    /**
     * 處理登入並回傳 Token
     */
    public function login(array $credentials): array
    {
        // NOTE: 先使用 session驗證帳號、密碼，再提供給使用者 token 使用
        $result = auth('session')->attempt($credentials);
        Assert::validate($result->isOK(), $result->reason() ?? '登入失敗');

        $user = auth()->user();
        Assert::found($user, '使用者未登入或不存在');

        $token = $user->generateAccessToken('ec-es-token');

        return [
            'user' => $user,
            'token' => $token->raw_token,
        ];
    }

    /**
     * 處理登出
     */
    public function logout(): void
    {
        $user = auth()->user();
        Assert::found($user, '使用者未登入或不存在');
        
        $user->revokeAllAccessTokens();
    }

    /**
     * 取得目前登入的使用者資料
     */
    public function me(): User
    {
        $user = auth()->user();
        Assert::found($user, '使用者未登入或不存在');
        return $user;
    }
}