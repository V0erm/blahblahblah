<?php

namespace Classes\Controllers;

class ErrorController
{
    /**
     * Show 404 Not Found page
     *
     * @route GET /404
     * @response 404 Page not found
     * @return void
     */
    public static function show404()
    {
        http_response_code(404);
        echo "404 — Page not found";
    }

    /**
     * Show 403 Forbidden page
     *
     * @route GET /403
     * @param \Exception|null $exception Optional exception that caused the error
     * @response 403 Forbidden
     * @return void
     */
    public static function show403($exception = null)
    {
        http_response_code(403);
        echo "403 — Forbidden";
    }

    /**
     * Show 500 Internal Server Error page
     *
     * @route GET /500
     * @param \Exception|null $exception Optional exception for debugging
     * @response 500 Server error
     * @return void
     */
    public static function show500($exception = null)
    {
        http_response_code(500);
        echo "500 — Server error";
        if ($exception) {
            echo "<pre>" . $exception->getMessage() . "</pre>";
        }
    }
}
