<?php

namespace Classes;
namespace Classes\Controllers;

class HomePageController
{
    public function show()
    {
        require __DIR__ . '/../views/homepage.php';
    }
}
