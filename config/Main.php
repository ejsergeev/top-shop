<?php

$config = [
  'title' => 'Online Shop',
  'defaultControllerName' => 'goods',
  'components' => [
    'db' => [
      'class' => App\services\DB::class,
      'config' => [
        'driver' => 'mysql',
        'host' => 'localhost',
        'dbname' => 'shop_db',
        'charset' => 'UTF8',
        'username' => 'root',
        'password' => '',
      ]
    ],
    'twigRenderer' => [
      'class' => App\services\renderers\TwigRenderer::class,
    ],
    'request' => [
      'class' => App\services\Request::class
    ],
    'GoodRepository' => [
      'class' => App\repositories\GoodRepository::class
    ],
    'UserRepository' => [
      'class' => App\repositories\UserRepository::class
    ],
    'OrderRepository' => [
      'class' => App\repositories\OrderRepository::class
    ],
    'OrderItemRepository' => [
      'class' => App\repositories\OrderItemRepository::class
    ],
    'basketService' => [
      'class' => App\services\BasketService::class
    ],
    'orderService' => [
      'class' => App\services\OrderService::class
    ],
    'authService' => [
      'class' => App\services\AuthService::class
    ]
  ]
];

$localConfig = __DIR__ . '/local.php';

if (file_exists($localConfig)) {
  $config = array_replace_recursive($config, include $localConfig);
}

return $config;
