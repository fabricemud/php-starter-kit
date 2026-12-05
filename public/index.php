<?php

use App\App\Request;
use App\Application;

require_once "../vendor/autoload.php";

/** @var Application */
$app = require_once "../bootstrap.php";


$app->run(Request::capture());
