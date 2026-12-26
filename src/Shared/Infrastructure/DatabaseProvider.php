<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure;

use PDO;
use Rocket\Container\Container;
use Rocket\Container\ServiceProvider;
use Rocket\Foundation\Config;
use RuntimeException;

final class DatabaseProvider implements ServiceProvider
{
    public function register(Container $container): void
    {
        $container->singleton(PDO::class, static function (Container $container): PDO {
            $path = $container->get(Config::class)->get('db.path');

            if (!is_string($path)) {
                throw new RuntimeException('db.path is not configured.');
            }

            $pdo = new PDO("sqlite:{$path}", options: [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000');
            $pdo->exec((string) file_get_contents(__DIR__ . '/schema.sql'));

            return $pdo;
        });
    }
}
