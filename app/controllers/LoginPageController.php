<?php

namespace Classes\Controllers;
use Classes\Controllers\AuthController;

/**
 * @OA\Get(
 *     path="/loginpage",
 *     summary="Show login page",
 *     @OA\Response(
 *         response=200,
 *         description="Login page HTML"
 *     )
 * )
 */


class LoginPageController
{
    public function show()
    {
        AuthController::generateCsrfToken();
        require __DIR__ . '/../views/loginpage.php';
    }
}
