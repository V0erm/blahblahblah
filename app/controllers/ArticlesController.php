<?php

namespace Classes;
namespace Classes\Controllers;

use Classes\MyModel;

class ArticlesController
{
    public function list()
    {
        $articles = MyModel::getAllArticles();
        require __DIR__ . '/../views/articleslist.php';
    }

    public function createForm()
    {
        require __DIR__ . '/../views/articlescreate.php';
    }

    public function create()
    {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        MyModel::createArticle($title, $content);

        header("Location: /articles");
        exit;
    }

    public function editForm($id)
    {
        $article = MyModel::getArticle((int)$id);
        require __DIR__ . '/../views/articlesedit.php';
    }

    public function update($id)
    {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        MyModel::updateArticle((int)$id, $title, $content);

        header("Location: /articles");
        exit;
    }

    public function delete($id)
    {
        MyModel::deleteArticle((int)$id);
        header("Location: /articles");
        exit;
    }
}
