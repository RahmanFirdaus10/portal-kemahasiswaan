<?php

// Pintu masuk Laravel di Vercel
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$_SERVER['HTTPS'] = 'on'; // Vercel selalu melayani lewat HTTPS
$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->handleRequest(Request::capture());
