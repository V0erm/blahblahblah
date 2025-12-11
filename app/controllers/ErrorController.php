<?php

namespace Classes\Controllers;

class ErrorController
{
    public static function show404()
    {
        http_response_code(404);
        echo "404 — Page not found";
    }

    public static function show403($exception = null)
    {
        http_response_code(403);
        echo "403 — Forbidden";
    }

    public static function show500($exception = null)
    {
        http_response_code(500);
        echo "500 — Server error";
        if ($exception) {
            echo "<pre>" . $exception->getMessage() . "</pre>";
        }
    }
}
