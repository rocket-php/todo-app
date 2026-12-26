<?php

declare(strict_types=1);

use App\Identity\Domain\InvalidCredentials;
use App\Shared\Presentation\SecurityHeaders;
use App\Todo\Domain\InvalidTodoTitle;
use App\Todo\Domain\TodoNotFound;
use Rocket\Foundation\Application;
use Rocket\Foundation\Env;
use Rocket\Http\Response;

require_once __DIR__ . '/../vendor/autoload.php';

Env::load(__DIR__ . '/../.env');

$app = new Application([
    'app' => ['debug' => Env::bool('APP_DEBUG')],
    'db' => ['path' => Env::get('DB_PATH', __DIR__ . '/../storage/todo.sqlite')],
]);

$app->discover(__DIR__ . '/../src', __DIR__ . '/../storage/discovery.php');
$app->middleware(SecurityHeaders::class);
$app->mapException(InvalidCredentials::class, 401);
$app->mapException(TodoNotFound::class, 404);
$app->mapException(InvalidTodoTitle::class, 422);
$app->get('/', static fn(): Response => Response::html((string) file_get_contents(__DIR__ . '/../resources/index.html')));

return $app;
