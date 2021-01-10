<?php

namespace App\tests;

use App\entities\Good;
use App\entities\Order;
use App\entities\OrderItem;
use App\repositories\GoodRepository;
use App\repositories\OrderItemRepository;
use App\repositories\OrderRepository;
use App\services\DB;
use App\services\OrderService;
use App\services\Request;
use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
  protected $container;
  protected $orderService;

  protected $form = [
    'name' => ' John Smith ',
    'phone' => '+7 (900) 123-45-67',
    'address' => 'Main street, 1',
  ];

  protected function setUp(): void
  {
    $this->container = new \stdClass();
    $this->container->request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();
    $this->container->db = $this->getMockBuilder(DB::class)
      ->disableOriginalConstructor()
      ->getMock();
    $this->container->GoodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();
    $this->container->OrderRepository = $this->getMockBuilder(OrderRepository::class)
      ->disableOriginalConstructor()
      ->getMock();
    $this->container->OrderItemRepository = $this->getMockBuilder(OrderItemRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

    $this->orderService = new OrderService();
    $this->orderService->setContainer($this->container);
  }

  protected function makeGood($id, $name, $price)
  {
    $good = new Good();
    $good->id = $id;
    $good->good_name = $name;
    $good->good_price = $price;

    return $good;
  }

  public function testValidateValidForm()
  {
    $this->assertSame([], $this->orderService->validate($this->form));
  }

  public function testValidateInvalidForm()
  {
    $errors = $this->orderService->validate(['name' => ' ', 'phone' => 'call me', 'address' => '']);

    $this->assertSame(['name', 'phone', 'address'], array_keys($errors));
  }

  public function testCreateWithEmptyBasket()
  {
    $this->container->request->method('getSession')->willReturn([]);
    $this->container->OrderRepository->expects($this->never())->method('save');

    $this->assertNull($this->orderService->create($this->form));
  }

  public function testCreateSkipsMissingGoods()
  {
    $this->container->request->method('getSession')
      ->willReturn([5 => ['id' => 5, 'good' => 'Removed', 'count' => 1]]);
    $this->container->GoodRepository->method('getOneObj')->willReturn(false);
    $this->container->OrderRepository->expects($this->never())->method('save');

    $this->assertNull($this->orderService->create($this->form));
  }

  public function testCreateOrder()
  {
    $this->container->request->method('getSession')->willReturn([
      1 => ['id' => 1, 'good' => 'Hoodie', 'count' => 2],
      2 => ['id' => 2, 'good' => 'Cap', 'count' => 1],
    ]);

    $this->container->GoodRepository->method('getOneObj')->willReturnMap([
      [1, $this->makeGood(1, 'Hoodie', '39.90')],
      [2, $this->makeGood(2, 'Cap', '12.00')],
    ]);

    $this->container->OrderRepository->expects($this->once())
      ->method('save')
      ->willReturnCallback(function (Order $order) {
        $order->id = 10;
      });

    $savedItems = [];
    $this->container->OrderItemRepository->expects($this->exactly(2))
      ->method('save')
      ->willReturnCallback(function (OrderItem $item) use (&$savedItems) {
        $savedItems[] = $item;
      });

    $this->container->db->expects($this->once())->method('beginTransaction');
    $this->container->db->expects($this->once())->method('commit');
    $this->container->db->expects($this->never())->method('rollBack');

    $this->container->request->expects($this->once())
      ->method('setSession')
      ->with('goods', []);

    $order = $this->orderService->create($this->form, 7);

    $this->assertSame(10, $order->id);
    $this->assertSame(7, $order->user_id);
    $this->assertSame('John Smith', $order->name);
    $this->assertSame(Order::STATUS_NEW, $order->status);
    $this->assertEquals(91.8, $order->total);

    $this->assertCount(2, $savedItems);
    $this->assertSame(10, $savedItems[0]->order_id);
    $this->assertSame('Hoodie', $savedItems[0]->good_name);
    $this->assertSame(2, $savedItems[0]->count);
  }

  public function testCreateRollsBackOnError()
  {
    $this->container->request->method('getSession')
      ->willReturn([1 => ['id' => 1, 'good' => 'Hoodie', 'count' => 1]]);
    $this->container->GoodRepository->method('getOneObj')
      ->willReturn($this->makeGood(1, 'Hoodie', '39.90'));
    $this->container->OrderRepository->method('save')
      ->willThrowException(new \RuntimeException('DB is down'));

    $this->container->db->expects($this->once())->method('rollBack');
    $this->container->db->expects($this->never())->method('commit');
    $this->container->request->expects($this->never())->method('setSession');

    $this->expectException(\RuntimeException::class);

    $this->orderService->create($this->form);
  }
}
