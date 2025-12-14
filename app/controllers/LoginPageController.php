<?php

namespace Classes\Controllers;

use Classes\Controllers\AuthController;

class LoginPageController
{
    /**
     * Display the login page
     *
     * Generates a CSRF token and renders the login view.
     *
     * @route GET /loginpage
     * @response 200 HTML content of the login page
     * @return void
     */
    public function show()
    {
        AuthController::generateCsrfToken();
        require __DIR__ . '/../views/loginpage.php';
    }
}
