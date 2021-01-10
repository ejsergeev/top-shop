<?php

namespace App\tests;

use App\entities\User;
use App\repositories\UserRepository;
use App\services\AuthService;
use App\services\Request;
use PHPUnit\Framework\TestCase;

class AuthServiceTest extends TestCase
{
  protected $request;
  protected $userRepository;
  protected $authService;

  protected function setUp(): void
  {
    $this->request = $this->getMockBuilder(Request::class)
      ->disableOriginalConstructor()
      ->getMock();

    $this->userRepository = $this->getMockBuilder(UserRepository::class)
      ->disableOriginalConstructor()
      ->getMock();

    $container = new \stdClass();
    $container->request = $this->request;
    $container->UserRepository = $this->userRepository;

    $this->authService = new AuthService();
    $this->authService->setContainer($container);
  }

  protected function getUser($isAdmin = 0)
  {
    $user = new User();
    $user->id = 7;
    $user->user_login = 'john';
    $user->user_password = password_hash('secret', PASSWORD_DEFAULT);
    $user->isAdmin = $isAdmin;

    return $user;
  }

  public function testLoginEmptyCredentials()
  {
    $this->userRepository->expects($this->never())->method('getByLogin');

    $this->assertFalse($this->authService->login('', ''));
  }

  public function testLoginUnknownUser()
  {
    $this->userRepository->method('getByLogin')->willReturn(false);
    $this->request->expects($this->never())->method('setSession');

    $this->assertFalse($this->authService->login('nobody', 'secret'));
  }

  public function testLoginWrongPassword()
  {
    $this->userRepository->method('getByLogin')->willReturn($this->getUser());
    $this->request->expects($this->never())->method('setSession');

    $this->assertFalse($this->authService->login('john', 'wrong'));
  }

  public function testLoginSuccess()
  {
    $this->userRepository->method('getByLogin')->with('john')->willReturn($this->getUser());

    $this->request->expects($this->once())->method('regenerateSession');
    $this->request->expects($this->once())
      ->method('setSession')
      ->with(AuthService::SESSION_KEY, 7);

    $this->assertTrue($this->authService->login('john', 'secret'));
    $this->assertTrue($this->authService->isAuth());
    $this->assertFalse($this->authService->isAdmin());
  }

  public function testGetUserFromSession()
  {
    $user = $this->getUser(1);

    $this->request->method('getSession')->with(AuthService::SESSION_KEY)->willReturn(7);
    $this->userRepository->expects($this->once())
      ->method('getOneObj')
      ->with(7)
      ->willReturn($user);

    $this->assertSame($user, $this->authService->getUser());
    $this->assertTrue($this->authService->isAdmin());
  }

  public function testGuest()
  {
    $this->request->method('getSession')->willReturn([]);
    $this->userRepository->expects($this->never())->method('getOneObj');

    $this->assertNull($this->authService->getUser());
    $this->assertFalse($this->authService->isAuth());
    $this->assertFalse($this->authService->isAdmin());
  }

  public function testLogout()
  {
    $this->request->expects($this->once())
      ->method('setSession')
      ->with(AuthService::SESSION_KEY, null);
    $this->request->method('getSession')->willReturn(null);

    $this->authService->logout();

    $this->assertFalse($this->authService->isAuth());
  }
}
