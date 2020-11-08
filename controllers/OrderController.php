<?php

namespace App\controllers;

class OrderController extends Controller
{
  protected $defaultAction = 'add';

  public function addAction()
  {
      $request = $this->app->request;

      if (empty($request->getSession('goods'))) {
          $request->redirect('/basket/all', 'Your basket is empty');
          return '';
      }

      $user = $this->app->authService->getUser();
      $orderService = $this->app->orderService;
      $errors = [];
      $form = [
          'name' => $user ? trim($user->user_name . ' ' . $user->user_surname) : '',
          'phone' => $user ? $user->user_phone : '',
          'address' => '',
      ];

      if ($request->isPost()) {
          foreach ($form as $field => $value) {
              $form[$field] = trim((string)$request->post($field, ''));
          }

          $errors = $orderService->validate($form);

          if (empty($errors)) {
              $order = $orderService->create($form, $user ? $user->id : null);

              if (empty($order)) {
                  $request->redirect('/basket/all', 'Your basket is empty');
                  return '';
              }

              $request->redirect('/', 'Your order #' . $order->id . ' has been placed');
              return '';
          }
      }

      return $this->render('order', [
          'form' => $form,
          'errors' => $errors,
      ]);
  }
}
