<?php

namespace App\core;

use App\services\Request;
use App\services\renderers\TwigRenderer;

/**
 * @property Request $request
 * @property TwigRenderer $twigRenderer
 */
class App
{
  protected $config;
  protected $container;

  public function getContainer()
  {
    if (empty($this->container)) {
      $this->container = new Container($this->getConfig('components'));
    }

    return $this->container;
  }

  public function run($config)
  {
    $this->config = $config;
    $this->runController();
  }

  public function __get($name)
  {
    return $this->getContainer()->$name;
  }

  protected function runController()
  {
    $request = $this->request;
    $controllerName = $request->getController();
    $actionName = $request->getAction();

    $controllerClass = "\\App\\controllers\\" . ucfirst($controllerName) . 'Controller';

    $renderer = $this->twigRenderer;

    if (!class_exists($controllerClass)) {
      http_response_code(404);
      echo $renderer->render('404');
      return;
    }

    /** @var \App\controllers\Controller $controller */
    $controller = new $controllerClass($renderer, $this);
    echo $controller->run($actionName);
  }

  public function getConfig($name = '')
  {
    if (empty($name)) {
      return $this->config;
    }

    if (empty($this->config[$name])) {
      return [];
    }

    return $this->config[$name];
  }
}
