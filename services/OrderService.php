<?php

namespace App\services;

use App\entities\Order;
use App\entities\OrderItem;

class OrderService
{
  protected $container;

  public function setContainer($container)
  {
    $this->container = $container;
  }

  /**
   * @param array $form
   * @return array field => error message
   */
  public function validate(array $form)
  {
    $errors = [];

    if (trim($form['name'] ?? '') === '') {
      $errors['name'] = 'Name is required';
    }

    if (!preg_match('#^\+?[\d\s\-()]{6,20}$#', trim($form['phone'] ?? ''))) {
      $errors['phone'] = 'Phone number is not valid';
    }

    if (trim($form['address'] ?? '') === '') {
      $errors['address'] = 'Address is required';
    }

    return $errors;
  }

  /**
   * Creates an order from the basket stored in the session
   * @param array $form name, phone, address
   * @param int|null $userId
   * @return Order|null
   */
  public function create(array $form, $userId = null)
  {
    $request = $this->container->request;
    $basket = $request->getSession('goods');

    if (empty($basket)) {
      return null;
    }

    $goodRepository = $this->container->GoodRepository;
    $items = [];
    $total = 0;

    foreach ($basket as $id => $basketItem) {
      $good = $goodRepository->getOneObj($id);
      if (empty($good)) {
        continue;
      }

      $item = new OrderItem();
      $item->good_id = $good->id;
      $item->good_name = $good->good_name;
      $item->price = $good->good_price;
      $item->count = max(1, (int)$basketItem['count']);

      $total += $item->price * $item->count;
      $items[] = $item;
    }

    if (empty($items)) {
      return null;
    }

    $order = new Order();
    $order->user_id = $userId;
    $order->name = trim($form['name']);
    $order->phone = trim($form['phone']);
    $order->address = trim($form['address']);
    $order->total = round($total, 2);
    $order->status = Order::STATUS_NEW;
    $order->date_created = date('Y-m-d H:i:s');

    $db = $this->container->db;
    $db->beginTransaction();

    try {
      $this->container->OrderRepository->save($order);

      foreach ($items as $item) {
        $item->order_id = $order->id;
        $this->container->OrderItemRepository->save($item);
      }

      $db->commit();
    } catch (\Throwable $e) {
      $db->rollBack();
      throw $e;
    }

    $request->setSession('goods', []);

    return $order;
  }
}
