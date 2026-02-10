<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// NOTE: 需要登入才能操作的 API路由
$routes->group('api/v1', ['filter' => ['cookie_auth','tokens']], function($routes) {
    // NOTE: 故障碼路由
    $routes->group("errors", function($routes){
        $routes->get('/', 'Api\ErrorCodeController::index', ['as' => 'error_index']);
        $routes->get('(:num)', 'Api\ErrorCodeController::show/$1', ['as' => 'error_detail']);
    });
});

// NOTE: 無 filter路由
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('api/v1/test-elevator', 'Api\TestElevator::index');
$routes->post('api/v1/login', 'Api\AuthController::login', ['as' => 'login']);