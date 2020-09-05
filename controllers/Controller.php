<?php

namespace App\controllers;

use App\core\App;
use App\services\renderers\TwigRenderer;


/**
 * @property TwigRenderer $renderer
 */

abstract class Controller
{
    protected $defaultAction = 'all';
    public $renderer;
    /** @var App */
    protected $app;

    public function __construct($renderer, $app)
    {
        $this->renderer = $renderer;
        $this->app = $app;
    }

    public function run($actionName)
    {
        $action = empty($actionName) ? $this->defaultAction : $actionName;
        $method = $action . 'Action';

        if (!method_exists($this, $method)) {
            return $this->notFound();
        }

        return $this->$method();
    }

    protected function render($template, $params = [])
    {
        $params += [
            'menu' => $this->getMenu(),
            'flash' => $this->app->request->getFlash(),
        ];

        return $this->renderer->render($template, $params);
    }

    protected function notFound()
    {
        http_response_code(404);
        return $this->render('404');
    }

    protected function getMenu()
    {
      return [
        [
          'name' => 'Login',
          'href' => '/auth/login'
        ],
        [
          'name' => 'All Users',
          'href' => '/user/all'
        ],
        [
          'name' => 'All Goods',
          'href' => '/good/all'
        ],
        [
          'name' => 'Add Good',
          'href' => '/good/add'
        ],
        [
          'name' => 'Basket',
          'href' => '/basket/all'
        ]

      ];
    }

    public function getRepository($repositoryName)
    {
      return $this->app->db->getRepository($repositoryName);
    }

}
