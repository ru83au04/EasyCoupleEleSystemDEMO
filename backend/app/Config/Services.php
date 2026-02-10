<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use App\Libraries\Services\FileService;
use App\Libraries\Services\BalanceService;
use App\Libraries\Services\ElevatorService;
use App\Libraries\Services\AddressService;
use App\Libraries\Services\ErrorCodeService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */

    /**
     * Noah 2025-12-27
     * - 檔案 Service
     */
    public static function fileSrv(bool $getShared = true): FileService
    {
        if ($getShared) {
            // 使用 getSharedInstance 確保 Service 是單例的
            // 'mycustomservice' 是 Service 的「名稱」，通常是方法名稱的小寫形式
            return static::getSharedInstance('fileSrv');
        }

        // 如果不需要單例，每次都創建新實例
        return new FileService();
    }

    /**
     * Noah 2025-12-27
     * - 平衡負載測試 Service
     */
    public static function balanceSrv(bool $getShared = true): BalanceService
    {
        if ($getShared) {
            return static::getSharedInstance('balanceSrv');
        }

        return new BalanceService();
    }

    /**
     * Noah 2025-12-27
     * - 工地資訊 Service
     */
    public static function addressSrv(bool $getShared = true): AddressService
    {
        if ($getShared) {
            return static::getSharedInstance('addressSrv');
        }

        return new AddressService();
    }

    /**
     * Noah 2025-12-27
     * - 故障碼 Service
     */
    public static function errorCodeSrv(bool $getShared = true): ErrorCodeService
    {
        if ($getShared) {
            return static::getSharedInstance('errorCodeSrv');
        }

        return new ErrorCodeService();
    }

    /**
     * Noah 2025-12-27
     * - 電梯 Service
     */
    public static function elevatorSrv(bool $getShared = true): ElevatorService
    {
        if ($getShared) {
            return static::getSharedInstance('elevatorSrv');
        }

        return new ElevatorService();
    }
}
