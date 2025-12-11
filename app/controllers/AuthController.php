<?php

namespace Classes\Controllers;


use Classes\Models\Database;

/**
 * @OA\Tag(
 *     name="Auth",
 *     description="Authentication endpoints: login, registration, logout"
 * )
 */

class AuthController
{
        /**
     * @OA\Post(
     *     path="/login",
     *     summary="Login user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"login","password"},
     *                 @OA\Property(property="login", type="string", description="User login"),
     *                 @OA\Property(property="password", type="string", description="User password"),
     *                 @OA\Property(property="csrf_token", type="string", description="CSRF token")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=302, description="Redirect after successful login"),
     *     @OA\Response(response=401, description="Wrong login or password")
     * )
     */

    public static function login()
    {
        $login = htmlspecialchars($_POST["login"] ?? "", ENT_QUOTES, 'UTF-8');
        $password = $_POST["password"] ?? "";

        /*
         * csrf token check
         */
        if (!isset($_POST["csrf_token"]) || !self::checkCsrfToken($_POST["csrf_token"])) {
            $_SESSION["auth_error"] = "Wrong CSRF Token.";
            self::redirect("/loginpage");
        }

        /*
         * connecting to the db, prepared statements
         */
        $user = Database::selectOne(
            "SELECT id, login, password FROM users WHERE login = ?", 
            [$login]
        );

        if (!$user || !password_verify($password, $user["password"])) {
            $_SESSION["auth_error"] = "Wrong login or password.";
            self::redirect("/loginpage");
        }

        /*
         * fixation of session if success
         */
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_login"] = $user["login"];

        self::redirect("/");
    }

    /**
     * @OA\Post(
     *     path="/register",
     *     summary="Register new user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 required={"login","password","password_2"},
     *                 @OA\Property(property="login", type="string", description="Desired username"),
     *                 @OA\Property(property="password", type="string", description="Password"),
     *                 @OA\Property(property="password_2", type="string", description="Repeat password"),
     *                 @OA\Property(property="csrf_token", type="string", description="CSRF token")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=302, description="Redirect after successful registration"),
     *     @OA\Response(response=400, description="Validation error or login exists")
     * )
     */

    public static function reg()
    {
        /*  
         * filter for the data
         */
        $login = htmlspecialchars($_POST["login"] ?? "", ENT_QUOTES, 'UTF-8');
        $password = $_POST["password"] ?? "";
        $password2 = $_POST["password_2"] ?? "";

        /*
         * CSRF
         */
        if (!isset($_POST["csrf_token"]) || !self::checkCsrfToken($_POST["csrf_token"])) {
            $_SESSION["reg_error"] = "Wrong CSRF token.";
            self::redirect("/loginpage");
        }

        if (empty($login) || empty($password)) {
            $_SESSION["reg_error"] = "Fill all the fields.";
            self::redirect("/loginpage");
        }

        if ($password !== $password2) {
            $_SESSION["reg_error"] = "Password doesn't match.";
            self::redirect("/loginpage");
        }

        /*
         * Checking the login in db
         */
        $exists = Database::selectOne("SELECT id FROM users WHERE login = ?", [$login]);
        if ($exists) {
            $_SESSION["reg_error"] = "Такий логін вже існує.";
            self::redirect("/register");
        }

        /*
         * password hashing
         */
        $hash = password_hash($password, PASSWORD_DEFAULT);

        /*
         * inserting the user with prepared statements
         */
        Database::query(
            "INSERT INTO users (login, password) VALUES (?, ?)",
            [$login, $hash]
        );

        $_SESSION["reg_success"] = "Registration was successfull.";
        self::redirect("/loginpage");
    }

     /**
     * @OA\Post(
     *     path="/logout",
     *     summary="Logout user",
     *     tags={"Auth"},
     *     @OA\Response(response=302, description="Redirect after logout")
     * )
     */

    public static function logout()
    {
        /*
         * destroying the session after the logout
         */
        session_unset();
        session_destroy();
        self::redirect("/");
    }

    public static function generateCsrfToken()
    {
        /*
         * CSRF token creation
         */
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }

    public static function checkCsrfToken($token)
    {
        return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
    }

    public static function isLogged()
    {
        /*
         * checking if logged
         */
        return !empty($_SESSION["user_id"]);
    }

    private static function redirect($url)
    {
        header("Location: $url");
        exit();
    }
}
