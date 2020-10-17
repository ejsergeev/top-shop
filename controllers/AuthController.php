<?php

namespace App\controllers;

class AuthController extends Controller
{
  protected $defaultAction = 'login';

  public function loginAction()
  {
      $request = $this->app->request;
      $authService = $this->app->authService;

      if ($authService->isAuth()) {
          $request->redirect('/');
          return '';
      }

      $login = '';
      $error = '';

      if ($request->isPost()) {
          $login = trim((string)$request->post('user_login', ''));
          $password = (string)$request->post('user_password', '');

          if ($authService->login($login, $password)) {
              $request->redirect('/', 'Welcome, ' . $login . '!');
              return '';
          }

          $error = 'Wrong login or password';
      }

      return $this->render('auth', [
          'login' => $login,
          'error' => $error,
      ]);
  }

  public function logoutAction()
  {
      $this->app->authService->logout();
      $this->app->request->redirect('/', 'You have been logged out');
      return '';
  }
}
