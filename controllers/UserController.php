<?php

namespace App\controllers;

class UserController extends Controller
{
    public function allAction ()
    {
        $users = $this->getRepository('User')->getAllObj();

        return $this->render('userAll', [
          'users' => $users
        ]);
    }

    public function oneAction ()
    {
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
