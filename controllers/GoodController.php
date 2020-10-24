<?php

namespace App\controllers;

use App\entities\Good;

class GoodController extends Controller
{
    const PER_PAGE = 8;

    public function allAction()
    {
        $repository = $this->getRepository('Good');
        $page = max(1, (int)$this->app->request->get('page', 1));
        $total = $repository->count();
        $pages = max(1, (int)ceil($total / self::PER_PAGE));

        if ($page > $pages) {
            return $this->notFound();
        }

        $goods = $repository->getPage(self::PER_PAGE, ($page - 1) * self::PER_PAGE);

        return $this->render('goodAll', [
            'goods' => $goods,
            'page' => $page,
            'pages' => $pages,
            'title' => $this->app->getConfig('title'),
        ]);
    }

    public function oneAction()
    {
        $id = $this->app->request->getId();
        $good = empty($id) ? null : $this->getRepository('Good')->getOneObj($id);

        if (empty($good)) {
            return $this->notFound();
        }

        return $this->render('goodOne', ['good' => $good]);
    }

    public function addAction()
    {
        if (($response = $this->denyUnlessAdmin()) !== null) {
            return $response;
        }

        $request = $this->app->request;
        $errors = [];
        $form = [
            'good_name' => '',
            'good_description' => '',
            'good_price' => '',
            'good_image' => '',
        ];

        if ($request->isPost()) {
            foreach ($form as $field => $value) {
                $form[$field] = trim((string)$request->post($field, ''));
            }

            $errors = $this->validate($form);

            if (empty($errors)) {
                $good = new Good();
                $good->good_name = $form['good_name'];
                $good->good_description = $form['good_description'];
                $good->good_price = round((float)$form['good_price'], 2);
                $good->good_image = $form['good_image'] ?: null;

                $this->getRepository('Good')->save($good);

                $request->redirect('/good/one?id=' . $good->id, 'The item has been added');
                return '';
            }
        }

        return $this->render('goodAdd', [
            'form' => $form,
            'errors' => $errors,
        ]);
    }

    protected function validate(array $form)
    {
        $errors = [];

        if ($form['good_name'] === '') {
            $errors['good_name'] = 'Name is required';
        } elseif (mb_strlen($form['good_name']) > 150) {
            $errors['good_name'] = 'Name is too long';
        }

        if (!is_numeric($form['good_price']) || (float)$form['good_price'] <= 0) {
            $errors['good_price'] = 'Price must be a positive number';
        }

        if ($form['good_image'] !== '' && !filter_var($form['good_image'], FILTER_VALIDATE_URL)
            && strpos($form['good_image'], '/') !== 0) {
            $errors['good_image'] = 'Image must be a URL or an absolute path';
        }

        return $errors;
    }
}
