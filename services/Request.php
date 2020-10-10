<?php

namespace App\services;

class Request
{
  private $queryString;
  private $controllerName = 'good';
  private $actionName = 'all';
  private $params;
  private $id;

  public function __construct()
  {
    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
    }
    $this->queryString = $_SERVER['REQUEST_URI'] ?? '/';
    $this->prepareRequest();
  }

  public function prepareRequest()
  {
    $this->params = [
      'get' => $_GET,
      'post' => $_POST,
    ];

    $path = trim((string)parse_url($this->queryString, PHP_URL_PATH), '/');
    $parts = explode('/', $path);

    if (!empty($parts[0]) && preg_match('#^\w+$#', $parts[0])) {
      $this->controllerName = $parts[0];
      $this->actionName = '';

      if (!empty($parts[1]) && preg_match('#^\w+$#', $parts[1])) {
        $this->actionName = $parts[1];
      }
    }

    if (!empty($_GET['id'])) {
      $this->id = (int)$_GET['id'];
    }
  }

  public function getAction()
  {
    return $this->actionName;
  }

  public function getController()
  {
    return $this->controllerName;
  }

  public function getId()
  {
    return $this->id;
  }

  public function isPost()
  {
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
  }

  public function get($key, $default = null)
  {
    return $this->params['get'][$key] ?? $default;
  }

  public function post($key, $default = null)
  {
    return $this->params['post'][$key] ?? $default;
  }

  public function getSession($key = null)
  {
    if (empty($key)) {
      return $_SESSION;
    }

    if (empty($_SESSION[$key])) {
      return [];
    }

    return $_SESSION[$key];
  }

  public function setSession($key, $value)
  {
    $_SESSION[$key] = $value;
  }

  public function regenerateSession()
  {
    if (session_status() === PHP_SESSION_ACTIVE) {
      session_regenerate_id(true);
    }
  }

  public function sessionDestroy()
  {
    session_destroy();
  }

  public function getFlash()
  {
    $msg = $this->getSession('msg');
    unset($_SESSION['msg']);

    return empty($msg) ? '' : $msg;
  }

  public function redirect($url, $msg = '')
  {
    if (!empty($msg)) {
      $this->setSession('msg', $msg);
    }
    header('Location: ' . $url);
  }

  public function redirectApp($msg = '')
  {
    $this->redirect($_SERVER['HTTP_REFERER'] ?? '/', $msg);
  }
}
