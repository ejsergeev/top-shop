<?php

namespace App\tests;

use App\core\Container;
use App\services\DB;
use PHPUnit\Framework\TestCase;

class ContainerTest extends TestCase
{
  protected function getComponents()
  {
    $config = include dirname(__DIR__) . '/config/Main.php';

    return $config['components'];
  }

  public function test__getConfigNoKey()
  {
    $container = new Container($this->getComponents());

    $result = $container->__get('wrongName');

    $this->assertSame(null, $result);
  }

  public function test__getWithKey()
  {
    $container = new Container($this->getComponents());

    $result = $container->__get('db');

    $this->assertInstanceOf(DB::class, $result);
  }

  public function test__getReturnsSameInstance()
  {
    $container = new Container($this->getComponents());

    $this->assertSame($container->db, $container->db);
  }

  public function test__getUnknownClass()
  {
    $container = new Container(['broken' => ['class' => 'App\\NotExistingClass']]);

    $this->assertNull($container->broken);
  }
}
