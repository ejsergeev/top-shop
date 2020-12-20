<?php

namespace App\tests;

use App\services\Request;
use App\services\BasketService;
use App\repositories\GoodRepository;
use PHPUnit\Framework\TestCase;
use App\entities\Good;



class BasketServiceTest extends TestCase
{

  public function testAddEmptyId()
  {
    $request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $request->method('getId')
      ->willReturn(0);

    $goodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

    $basketService = new BasketService();
    $result = $basketService->add($request, $goodRepository);

    $this->assertFalse($result);

  }

  public function testAddEmptyGood()
  {
    $request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $request->method('getId')
      ->willReturn(1);

    $goodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

      $goodRepository->method('getOneObj')
        ->willReturn(0);

    $basketService = new BasketService();
    $result = $basketService->add($request, $goodRepository);

    $this->assertFalse($result);

  }

  public function testAddEmptyGoodId()
  {
    $request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $request->method('getId')
      ->willReturn(1);

    $goodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

      $good = $this->getMockBuilder(Good::class)
        ->disableOriginalConstructor()
        ->getMock();
      $good->id = 1;
      $good->good_name = 'Some Name';

      $goodRepository->method('getOneObj')
        ->willReturn($good);

      $request->method('getSession')
        ->willReturn([]);

    $basketService = new BasketService();
    $result = $basketService->add($request, $goodRepository);

    $this->assertTrue($result);

  }

  public function testAddNotEmptyGoodId()
  {
    $request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $request->method('getId')
      ->willReturn(1);

    $goodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

      $good = $this->getMockBuilder(Good::class)
        ->disableOriginalConstructor()
        ->getMock();
      $good->id = 1;
      $good->good_name = 'Some Name';

      $goodRepository->method('getOneObj')
        ->willReturn($good);

      $request->method('getSession')
        ->willReturn(['1' => ['id' => 1, 'good' => 'Some', 'count' => 1]]);

    $basketService = new BasketService();
    $result = $basketService->add($request, $goodRepository);

    $this->assertTrue($result);
  }

  protected function getRequestMock($id, array $session = [])
  {
    $request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $request->method('getId')
      ->willReturn($id);

    $request->method('getSession')
      ->willReturn($session);

    return $request;
  }

  public function testAddIncrementsCount()
  {
    $request = $this->getRequestMock(1, ['1' => ['id' => 1, 'good' => 'Some', 'price' => 10.0, 'count' => 1]]);

    $goodRepository = $this->getMockBuilder(GoodRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

    $good = new Good();
    $good->id = 1;
    $good->good_name = 'Some';
    $good->good_price = 10;

    $goodRepository->method('getOneObj')
      ->willReturn($good);

    $request->expects($this->once())
      ->method('setSession')
      ->with('goods', ['1' => ['id' => 1, 'good' => 'Some', 'price' => 10.0, 'count' => 2]]);

    $this->assertTrue((new BasketService())->add($request, $goodRepository));
  }

  public function testRemoveEmptyId()
  {
    $request = $this->getRequestMock(0);
    $request->expects($this->never())->method('setSession');

    $this->assertFalse((new BasketService())->remove($request));
  }

  public function testRemoveDecrementsCount()
  {
    $request = $this->getRequestMock(1, ['1' => ['id' => 1, 'good' => 'Some', 'count' => 3]]);

    $request->expects($this->once())
      ->method('setSession')
      ->with('goods', ['1' => ['id' => 1, 'good' => 'Some', 'count' => 2]]);

    $this->assertTrue((new BasketService())->remove($request));
  }

  public function testRemoveLastItemUnsetsGood()
  {
    $request = $this->getRequestMock(1, ['1' => ['id' => 1, 'good' => 'Some', 'count' => 1]]);

    $request->expects($this->once())
      ->method('setSession')
      ->with('goods', []);

    $this->assertTrue((new BasketService())->remove($request));
  }

  public function testDeleteEmptyId()
  {
    $request = $this->getRequestMock(null);
    $request->expects($this->never())->method('setSession');

    $this->assertFalse((new BasketService())->delete($request));
  }

  public function testDeleteRemovesGood()
  {
    $request = $this->getRequestMock(1, [
      '1' => ['id' => 1, 'good' => 'Some', 'count' => 5],
      '2' => ['id' => 2, 'good' => 'Other', 'count' => 1],
    ]);

    $request->expects($this->once())
      ->method('setSession')
      ->with('goods', ['2' => ['id' => 2, 'good' => 'Other', 'count' => 1]]);

    $this->assertTrue((new BasketService())->delete($request));
  }

  public function testGetTotal()
  {
    $basketService = new BasketService();

    $this->assertSame(0.0, (float)$basketService->getTotal([]));
    $this->assertSame(45.5, $basketService->getTotal([
      ['id' => 1, 'good' => 'A', 'price' => 10.0, 'count' => 3],
      ['id' => 2, 'good' => 'B', 'price' => 15.5, 'count' => 1],
    ]));
  }
}
