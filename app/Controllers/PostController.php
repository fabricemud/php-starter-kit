<?php

namespace App\Controllers;

use App\App\BaseController;
use App\App\Response;

final class PostController extends BaseController
{
    public function index(): Response
    {
        return view('home', ['title' => 'PostController']);
    }
}
