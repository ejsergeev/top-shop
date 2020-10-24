<?php

namespace App\controllers;

class UserController extends Controller
{
    public function allAction ()
    {
        if (($response = $this->denyUnlessAdmin()) !== null) {
            return $response;
        }

        $users = $this->getRepository('User')->getAllObj();

        return $this->render('userAll', [
          'users' => $users
        ]);
    }

    public function oneAction ()
    {
        if (($response = $this->denyUnlessAdmin()) !== null) {
            return $response;
        }

        $id = $this->app->request->getId();
        $user = empty($id) ? null : $this->getRepository('User')->getOneObj($id);

        if (empty($user)) {
            return $this->notFound();
        }

        return $this->render('userOne', [
          'user' => $user
        ]);
    }

}
