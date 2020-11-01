<?php

namespace App\entities;

class OrderItem extends Entity
{
  public $id;
  public $order_id;
  public $good_id;
  public $good_name;
  public $price;
  public $count;
}
