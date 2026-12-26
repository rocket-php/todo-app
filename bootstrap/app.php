<?php

declare(strict_types=1);

use Rocket\Foundation\Application;
use Rocket\Foundation\Env;
use Rocket\Http\Response;
use Todo\Http\SecurityHeaders;

require_once __DIR__ . '/../vendor/autoload.php';

Env::load(__DIR__ . '/../.env');

$app = new Application([
    'app' => ['debug' => Env::bool('APP_DEBUG')],
    'db' => ['path' => Env::get('DB_PATH', __DIR__ . '/../storage/todo.sqlite')],
]);

$app->discover(__DIR__ . '/../src', __DIR__ . '/../storage/discovery.php');
$app->middleware(SecurityHeaders::class);
$app->get('/', static fn(): Response => Response::html((string) file_get_contents(__DIR__ . '/../resources/index.html')));

return $app;
