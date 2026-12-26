<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure;

use App\Identity\Domain\TokenRepository;
use DateTimeImmutable;
use PDO;
use Rocket\Container\Bind;
use Rocket\Container\Service;

#[Service]
#[Bind(TokenRepository::class)]
final readonly class SqliteTokenRepository implements TokenRepository
{
    public function __construct(private PDO $db) {}

    public function add(string $tokenHash, int $userId, DateTimeImmutable $expiresAt): void
    {
        $this->db->prepare('INSERT INTO tokens (hash, user_id, expires_at) VALUES (?, ?, ?)')
            ->execute([$tokenHash, $userId, $expiresAt->getTimestamp()]);
    }

    public function findUserId(string $tokenHash, DateTimeImmutable $now): ?int
    {
        $query = $this->db->prepare('SELECT user_id FROM tokens WHERE hash = ? AND expires_at > ?');
        $query->execute([$tokenHash, $now->getTimestamp()]);
        $userId = $query->fetchColumn();

        return is_int($userId) ? $userId : null;
    }

    public function remove(string $tokenHash): void
    {
        $this->db->prepare('DELETE FROM tokens WHERE hash = ?')->execute([$tokenHash]);
    }
}
