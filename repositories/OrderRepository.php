<?php

namespace App\repositories;

use App\entities\Order;

class OrderRepository extends Repository
{
  public function getTableName()
  {
    return 'orders_tbl';
  }

  public function getEntityName()
  {
    return Order::class;
  }

  /**
   * @return Order[]
   */
  public function getLatest()
  {
    $sql = "SELECT * FROM {$this->getTableName()} ORDER BY id DESC";
    return $this->db->queryObjects($sql, $this->getEntityName());
  }

  /**
   * @param int $userId
   * @return Order[]
   */
  public function getByUserId($userId)
  {
    $sql = "SELECT * FROM {$this->getTableName()} WHERE user_id = :user_id ORDER BY id DESC";
    return $this->db->queryObjects($sql, $this->getEntityName(), [':user_id' => $userId]);
  }
}
