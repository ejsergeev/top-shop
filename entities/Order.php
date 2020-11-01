<?php

namespace App\entities;

class Order extends Entity
{
  const STATUS_NEW = 'new';
  const STATUS_PROCESSING = 'processing';
  const STATUS_DONE = 'done';
  const STATUS_CANCELLED = 'cancelled';

  public $id;
  public $user_id;
  public $name;
  public $phone;
  public $address;
  public $total;
  public $status = self::STATUS_NEW;
  public $date_created;
}
