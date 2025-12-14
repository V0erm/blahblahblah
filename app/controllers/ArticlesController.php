<?php

namespace Classes\Controllers;

use Classes\Models\MyModel;

class ArticlesController
{
    /**
     * List all articles
     *
     * @route GET /articles
     * @response 200 HTML page (articlelist.php) with all articles
     */
    public function list()
    {
        $articles = MyModel::getAllArticles();
        require __DIR__ . '/../views/articlelist.php';
    }

    /**
     * Show article creation form
     *
     * @route GET /articles/create
     * @response 200 HTML page (articlescreate.php)
     */
    public function createForm()
    {
        require __DIR__ . '/../views/articlescreate.php';
    }

    /**
     * Create a new article
     *
     * @route POST /articles/create
     * @param string $title Article title (from POST)
     * @param string $content Article content (from POST)
     * @response 302 Redirect to /articles after creation
     */
    public function create()
    {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        MyModel::createArticle($title, $content);

        header("Location: /articles");
        exit;
    }

    /**
     * Show article edit form
     *
     * @route GET /articles/edit/{id}
     * @param int $id Article ID
     * @response 200 HTML page (articlesedit.php)
     */
    public function editForm($id)
    {
        $article = MyModel::getArticle((int)$id);
        require __DIR__ . '/../views/articlesedit.php';
    }

    /**
     * Update an existing article
     *
     * @route POST /articles/edit/{id}
     * @param int $id Article ID
     * @param string $title Article title (from POST)
     * @param string $content Article content (from POST)
     * @response 302 Redirect to /articles after update
     */
    public function update($id)
    {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        MyModel::updateArticle((int)$id, $title, $content);

        header("Location: /articles");
        exit;
    }

    /**
     * Delete an article
     *
     * @route GET /articles/delete/{id}
     * @param int $id Article ID
     * @response 302 Redirect to /articles after deletion
     */
    public function delete($id)
    {
        MyModel::deleteArticle((int)$id);
        header("Location: /articles");
        exit;
    }
}
