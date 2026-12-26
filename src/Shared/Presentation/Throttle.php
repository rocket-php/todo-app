<?php

declare(strict_types=1);

namespace App\Shared\Presentation;

use Closure;
use PDO;
use Rocket\Http\HttpException;
use Rocket\Http\Middleware;
use Rocket\Http\Request;
use Rocket\Http\Response;

/**
 * Slows down password guessing on the sign-in routes.
 */
final readonly class Throttle implements Middleware
{
    private const int LIMIT = 10;

    private const int WINDOW = 60;

    public function __construct(private PDO $db) {}

    public function handle(Request $request, Closure $next): Response
    {
        $this->db->prepare('DELETE FROM attempts WHERE at <= ?')->execute([time() - self::WINDOW]);
        $this->db->prepare('INSERT INTO attempts (ip, at) VALUES (?, ?)')->execute([$request->ip, time()]);

        $count = $this->db->prepare('SELECT COUNT(*) FROM attempts WHERE ip = ?');
        $count->execute([$request->ip]);

        if ($count->fetchColumn() > self::LIMIT) {
            throw new HttpException(429, 'Too many attempts. Try again in a minute.', ['Retry-After' => (string) self::WINDOW]);
        }

        return $next($request);
    }
}
