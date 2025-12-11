<?php

namespace Classes\Controllers;

class HomePageController
{

    /**
     * @OA\Get(
     *     path="/",
     *     summary="Home page",
     *     description="Displays the homepage",
     *     @OA\Response(
     *         response=200,
     *         description="Home page HTML"
     *     )
     * )
     */

    public function show()
    {
        require __DIR__ . '/../views/homepage.php';
    }
}
