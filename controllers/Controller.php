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
            'user' => $this->app->authService->getUser(),
        ];

        return $this->renderer->render($template, $params);
    }

    protected function notFound()
    {
        http_response_code(404);
        return $this->render('404');
    }

    /**
     * Returns a response when the current user is not an admin, null otherwise
     * @return string|null
     */
    protected function denyUnlessAdmin()
    {
        $authService = $this->app->authService;

        if ($authService->isAdmin()) {
            return null;
        }

        if (!$authService->isAuth()) {
            $this->app->request->redirect('/auth/login', 'Please log in to continue');
            return '';
        }

        http_response_code(403);
        return $this->render('403');
    }

    protected function getMenu()
    {
        $authService = $this->app->authService;
        $menu = [
            ['name' => 'All Goods', 'href' => '/good/all'],
        ];

        if ($authService->isAdmin()) {
            $menu[] = ['name' => 'All Users', 'href' => '/user/all'];
            $menu[] = ['name' => 'Add Good', 'href' => '/good/add'];
        }

        $menu[] = ['name' => 'Basket', 'href' => '/basket/all'];

        if ($authService->isAuth()) {
            $menu[] = ['name' => 'Orders', 'href' => '/order/all'];
            $menu[] = ['name' => 'Logout', 'href' => '/auth/logout'];
        } else {
            $menu[] = ['name' => 'Login', 'href' => '/auth/login'];
        }

        return $menu;
    }

    public function getRepository($repositoryName)
    {
      return $this->app->db->getRepository($repositoryName);
    }

}
