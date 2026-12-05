<?php

use App\App\Router;
use App\Controllers\PostController;

/** @var Router $router */

$router->get('/', [PostController::class, 'index']);
