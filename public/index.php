<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SimpleFramework\Http\Request;
use SimpleFramework\Kernel;

$request = Request::createFromSuperglobal($_GET, $_POST, $_SERVER);
$kernel = new Kernel();
$response = $kernel->handle($request);
$response->send();

