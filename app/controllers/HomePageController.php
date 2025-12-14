<?php

namespace Classes\Controllers;

class HomePageController
{
    /**
     * Display the homepage
     *
     * @route GET /
     * @response 200 HTML content of the homepage
     * @return void
     */
    public function show()
    {
        require __DIR__ . '/../views/homepage.php';
    }
}
