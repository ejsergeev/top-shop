<?php

namespace App\controllers;

use App\entities\Order;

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

              $url = $user ? '/order/one?id=' . $order->id : '/';
              $request->redirect($url, 'Your order #' . $order->id . ' has been placed');
              return '';
          }
      }

      return $this->render('order', [
          'form' => $form,
          'errors' => $errors,
      ]);
  }

  public function allAction()
  {
      $authService = $this->app->authService;
      $user = $authService->getUser();

      if (empty($user)) {
          $this->app->request->redirect('/auth/login', 'Please log in to see your orders');
          return '';
      }

      $repository = $this->getRepository('Order');
      $orders = $authService->isAdmin() ? $repository->getLatest() : $repository->getByUserId($user->id);

      return $this->render('orderAll', ['orders' => $orders]);
  }

  public function oneAction()
  {
      $order = $this->findAccessibleOrder();

      if (empty($order)) {
          return $this->notFound();
      }

      return $this->render('orderOne', [
          'order' => $order,
          'items' => $this->getRepository('OrderItem')->getByOrderId($order->id),
          'statuses' => $this->getStatuses(),
      ]);
  }

  public function statusAction()
  {
      if (($response = $this->denyUnlessAdmin()) !== null) {
          return $response;
      }

      $request = $this->app->request;
      $order = $this->findAccessibleOrder();
      $status = $request->post('status');

      if (empty($order) || !$request->isPost() || !in_array($status, $this->getStatuses(), true)) {
          return $this->notFound();
      }

      $order->status = $status;
      $this->getRepository('Order')->save($order);

      $request->redirect('/order/one?id=' . $order->id, 'The order status has been updated');
      return '';
  }

  /**
   * @return Order|null
   */
  protected function findAccessibleOrder()
  {
      $authService = $this->app->authService;
      $user = $authService->getUser();
      $id = $this->app->request->getId();

      if (empty($user) || empty($id)) {
          return null;
      }

      $order = $this->getRepository('Order')->getOneObj($id);

      if (empty($order) || (!$authService->isAdmin() && $order->user_id != $user->id)) {
          return null;
      }

      return $order;
  }

  protected function getStatuses()
  {
      return [Order::STATUS_NEW, Order::STATUS_PROCESSING, Order::STATUS_DONE, Order::STATUS_CANCELLED];
  }
}
