<?php

namespace App\services;

use App\entities\User;

class AuthService
{
  const SESSION_KEY = 'user_id';

  protected $container;
  protected $user;

  public function setContainer($container)
  {
    $this->container = $container;
  }

  /**
   * @param string $login
   * @param string $password
   * @return bool
   */
  public function login($login, $password)
  {
    if ($login === '' || $password === '') {
      return false;
    }

    $user = $this->container->UserRepository->getByLogin($login);

    if (empty($user) || !password_verify($password, $user->user_password)) {
      return false;
    }

    $request = $this->container->request;
    $request->regenerateSession();
    $request->setSession(self::SESSION_KEY, (int)$user->id);
    $this->user = $user;

    return true;
  }

  public function logout()
  {
    $this->container->request->setSession(self::SESSION_KEY, null);
    $this->user = null;
  }

  /**
   * @return User|null
   */
  public function getUser()
  {
    if (!empty($this->user)) {
      return $this->user;
    }

    $id = $this->container->request->getSession(self::SESSION_KEY);

    if (empty($id)) {
      return null;
    }

    $user = $this->container->UserRepository->getOneObj($id);
    $this->user = empty($user) ? null : $user;

    return $this->user;
  }

  public function isAuth()
  {
    return !empty($this->getUser());
  }

  public function isAdmin()
  {
    $user = $this->getUser();

    return !empty($user) && !empty($user->isAdmin);
  }
}
