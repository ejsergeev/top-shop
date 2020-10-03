<?php

namespace App\repositories;

use App\entities\Entity;
use App\services\DB;

abstract class Repository
{
  /**
   * @var DB
   */

  public $db;
  public $container;

  abstract protected function getTableName();
  abstract protected function getEntityName();


  protected function setDB()
  {
      $this->db = $this->container->db;
  }

  public function setContainer($container){
    $this->container = $container;
    $this->setDB();
  }

  public function getOne($id)
  {
      $sql = "SELECT * FROM {$this->getTableName()} WHERE id = :id";
      $params = [':id' => $id];
      return $this->db->find($sql, $params);
  }

  public function getOneObj($id)
  {
      $tableName = $this->getTableName();
      $sql = "SELECT * FROM {$tableName} WHERE id = :id";
      $params = [':id' => $id];
      return $this->db->queryObject($sql, $this->getEntityName(), $params);
  }

  public function getOneBy($field, $value)
  {
      if (!preg_match('#^\w+$#', $field)) {
          throw new \InvalidArgumentException('Invalid field name: ' . $field);
      }

      $sql = "SELECT * FROM {$this->getTableName()} WHERE {$field} = :value LIMIT 1";
      return $this->db->queryObject($sql, $this->getEntityName(), [':value' => $value]);
  }

  public function getAllObj()
  {
      $tableName = $this->getTableName();
      $sql = "SELECT * FROM {$tableName}";
      return $this->db->queryObjects($sql, $this->getEntityName());
  }

  public function getPage($limit, $offset = 0)
  {
      $limit = max(1, (int)$limit);
      $offset = max(0, (int)$offset);
      $sql = "SELECT * FROM {$this->getTableName()} ORDER BY id LIMIT {$limit} OFFSET {$offset}";
      return $this->db->queryObjects($sql, $this->getEntityName());
  }

  public function count()
  {
      $sql = "SELECT COUNT(*) AS cnt FROM {$this->getTableName()}";
      return (int)$this->db->find($sql)['cnt'];
  }

  public function getAll()
  {
      $sql = "SELECT * FROM {$this->getTableName()}";
      return $this->db->findAll($sql);
  }

  public function insert(Entity $entity)
  {
      $fields = [];
      $params = [];

      foreach (get_object_vars($entity) as $fieldName => $value) {
          if ($fieldName == 'id') {
              continue;
          }
          $fields[] = $fieldName;
          $params[':' . $fieldName] = $value;
      }

      $sql = "INSERT INTO {$this->getTableName()} (" . implode(', ', $fields) . ")"
          . " VALUES (" . implode(', ', array_keys($params)) . ")";
      $this->db->exec($sql, $params);

      $entity->id = $this->db->lastInsertId();
  }

  public function update(Entity $entity)
  {
      $set = [];
      $params = [];

      foreach (get_object_vars($entity) as $fieldName => $value) {
          $params[':' . $fieldName] = $value;
          if ($fieldName != 'id') {
              $set[] = $fieldName . ' = :' . $fieldName;
          }
      }

      $sql = "UPDATE {$this->getTableName()} SET " . implode(', ', $set) . " WHERE id = :id";
      $this->db->exec($sql, $params);
  }

  public function delete(Entity $entity)
  {
      $sql = "DELETE FROM {$this->getTableName()} WHERE id = :id";
      $this->db->exec($sql, [':id' => $entity->id]);
  }

  public function save(Entity $entity)
  {
      if (empty($entity->id)) {
          $this->insert($entity);
      } else {
          $this->update($entity);
      }
  }
}
