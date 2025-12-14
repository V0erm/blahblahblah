<?php

namespace Classes\Controllers;

use Classes\Models\Database;

class AuthController
{
    /**
     * Login user
     *
     * @route POST /login
     * @param string $login User login (from POST)
     * @param string $password User password (from POST)
     * @param string $csrf_token CSRF token
     * @response 302 Redirect to homepage on success
     * @response 401 Wrong login or password / invalid CSRF
     */
    public static function login()
    {
        $login = htmlspecialchars($_POST["login"] ?? "", ENT_QUOTES, 'UTF-8');
        $password = $_POST["password"] ?? "";

        // CSRF check
        if (!isset($_POST["csrf_token"]) || !self::checkCsrfToken($_POST["csrf_token"])) {
            $_SESSION["auth_error"] = "Wrong CSRF Token.";
            self::redirect("/loginpage");
        }

        $user = Database::selectOne(
            "SELECT id, login, password FROM users WHERE login = ?", 
            [$login]
        );

        if (!$user || !password_verify($password, $user["password"])) {
            $_SESSION["auth_error"] = "Wrong login or password.";
            self::redirect("/loginpage");
        }

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_login"] = $user["login"];

        self::redirect("/");
    }

    /**
     * Register new user
     *
     * @route POST /register
     * @param string $login Desired username
     * @param string $password Password
     * @param string $password_2 Repeat password
     * @param string $csrf_token CSRF token
     * @response 302 Redirect to login page on success
     * @response 400 Validation error or login exists
     */
    public static function reg()
    {
        $login = htmlspecialchars($_POST["login"] ?? "", ENT_QUOTES, 'UTF-8');
        $password = $_POST["password"] ?? "";
        $password2 = $_POST["password_2"] ?? "";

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

        $exists = Database::selectOne("SELECT id FROM users WHERE login = ?", [$login]);
        if ($exists) {
            $_SESSION["reg_error"] = "Такий логін вже існує.";
            self::redirect("/register");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        Database::query(
            "INSERT INTO users (login, password) VALUES (?, ?)",
            [$login, $hash]
        );

        $_SESSION["reg_success"] = "Registration was successful.";
        self::redirect("/loginpage");
    }

    /**
     * Logout user
     *
     * @route POST /logout
     * @response 302 Redirect to homepage
     */
    public static function logout()
    {
        session_unset();
        session_destroy();
        self::redirect("/");
    }

    /**
     * Generate CSRF token
     *
     * @return string CSRF token
     */
    public static function generateCsrfToken()
    {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }

    /**
     * Check CSRF token validity
     *
     * @param string $token Token to verify
     * @return bool True if valid, false otherwise
     */
    public static function checkCsrfToken($token)
    {
        return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
    }

    /**
     * Check if user is logged in
     *
     * @return bool True if logged in
     */
    public static function isLogged()
    {
        return !empty($_SESSION["user_id"]);
    }

    /**
     * Internal redirect helper
     *
     * @param string $url URL to redirect to
     * @return void
     */
    private static function redirect($url)
    {
        header("Location: $url");
        exit();
    }
}
