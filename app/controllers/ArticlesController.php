<?php

namespace Classes\Controllers;

use Classes\Models\MyModel;

/**
 * @OA\Schema(
 *     schema="Article",
 *     type="object",
 *     title="Article",
 *     required={"id","title","content"},
 *     @OA\Property(property="id", type="integer", description="Article ID"),
 *     @OA\Property(property="title", type="string", description="Title of the article"),
 *     @OA\Property(property="content", type="string", description="Content of the article")
 * )
 */
class ArticlesController
{
    /**
     * @OA\Get(
     *     path="/articles",
     *     summary="List all articles",
     *     description="Returns a list of all articles",
     *     @OA\Response(
     *         response=200,
     *         description="List of articles",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Article"))
     *     )
     * )
     */
    public function list()
    {
        $articles = MyModel::getAllArticles();
        require __DIR__ . '/../views/articlelist.php';
    }

    /**
     * @OA\Get(
     *     path="/articles/create",
     *     summary="Get article creation form",
     *     description="Displays the form to create a new article",
     *     @OA\Response(response=200, description="Article creation form")
     * )
     */
    public function createForm()
    {
        require __DIR__ . '/../views/articlescreate.php';
    }

    /**
     * @OA\Post(
     *     path="/articles/create",
     *     summary="Create a new article",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","content"},
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="content", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Article created successfully")
     * )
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
     * @OA\Get(
     *     path="/articles/edit/{id}",
     *     summary="Get article edit form",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Article edit form")
     * )
     */
    public function editForm($id)
    {
        $article = MyModel::getArticle((int)$id);
        require __DIR__ . '/../views/articlesedit.php';
    }

    /**
     * @OA\Post(
     *     path="/articles/edit/{id}",
     *     summary="Update an article",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","content"},
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="content", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Article updated successfully")
     * )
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
     * @OA\Get(
     *     path="/articles/delete/{id}",
     *     summary="Delete an article",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Article deleted successfully")
     * )
     */
    public function delete($id)
    {
        MyModel::deleteArticle((int)$id);
        header("Location: /articles");
        exit;
    }
}
