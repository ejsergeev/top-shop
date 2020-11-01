<?php

namespace App\repositories;

use App\entities\OrderItem;

class OrderItemRepository extends Repository
{
  public function getTableName()
  {
    return 'order_items_tbl';
  }

  public function getEntityName()
  {
    return OrderItem::class;
  }

  /**
   * @param int $orderId
   * @return OrderItem[]
   */
  public function getByOrderId($orderId)
  {
    $sql = "SELECT * FROM {$this->getTableName()} WHERE order_id = :order_id ORDER BY id";
    return $this->db->queryObjects($sql, $this->getEntityName(), [':order_id' => $orderId]);
  }
}
