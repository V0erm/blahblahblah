<?php
require __DIR__ . '/../vendor/autoload.php';

session_start();

use Pecee\SimpleRouter\SimpleRouter;
use Pecee\Http\Request;
use Pecee\SimpleRouter\Exceptions\NotFoundHttpException;

use Classes\Controllers\HomePageController;
use Classes\Controllers\LoginPageController;
use Classes\Controllers\AuthController;
use Classes\Controllers\ErrorController;
use Classes\Controllers\AboutMeController; 
use Classes\Controllers\ArticlesController;

// ----- ROUTES -----

// Home page
SimpleRouter::get('/', [HomePageController::class, 'show']);

// Login page
SimpleRouter::get('/loginpage', [LoginPageController::class, 'show']);

// About Me page
SimpleRouter::get('/aboutme', [AboutMeController::class, 'show']);

//articlesconrtoller
SimpleRouter::get('/articles', [ArticlesController::class, 'list']);
SimpleRouter::get('/articles/create', [ArticlesController::class, 'createForm']);
SimpleRouter::post('/articles/create', [ArticlesController::class, 'create']);

SimpleRouter::get('/articles/edit/{id}', [ArticlesController::class, 'editForm']);
SimpleRouter::post('/articles/edit/{id}', [ArticlesController::class, 'update']);

SimpleRouter::get('/articles/delete/{id}', [ArticlesController::class, 'delete']);

// Login form POST
SimpleRouter::post('/login', [AuthController::class, 'login']);

// ----- ERROR HANDLING -----
SimpleRouter::error(function(Request $request, \Exception $exception) {

    if ($exception instanceof NotFoundHttpException) {
        ErrorController::show404();
    } elseif ($exception->getCode() === 403) {
        ErrorController::show403($exception);
    } else {
        ErrorController::show500($exception);
    }

    exit;
});

// ----- START ROUTER -----
SimpleRouter::start();
