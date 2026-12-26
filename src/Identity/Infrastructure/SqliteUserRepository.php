<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure;

use App\Identity\Domain\Email;
use App\Identity\Domain\EmailAlreadyRegistered;
use App\Identity\Domain\User;
use App\Identity\Domain\UserRepository;
use PDO;
use PDOException;
use Rocket\Container\Bind;
use Rocket\Container\Service;

#[Service]
#[Bind(UserRepository::class)]
final readonly class SqliteUserRepository implements UserRepository
{
    public function __construct(private PDO $db) {}

    public function findById(int $id): ?User
    {
        return $this->findWhere('id = ?', $id);
    }

    public function findByEmail(Email $email): ?User
    {
        return $this->findWhere('email = ?', $email->value);
    }

    public function add(User $user): User
    {
        try {
            $this->db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
                ->execute([$user->email->value, $user->passwordHash]);
        } catch (PDOException $e) {
            throw $e->getCode() === '23000' ? new EmailAlreadyRegistered() : $e;
        }

        return new User((int) $this->db->lastInsertId(), $user->email, $user->passwordHash);
    }

    private function findWhere(string $condition, int|string $value): ?User
    {
        $query = $this->db->prepare("SELECT * FROM users WHERE {$condition}");
        $query->execute([$value]);

        /** @var array{id: int, email: string, password_hash: string}|false $row */
        $row = $query->fetch();

        return $row === false ? null : new User($row['id'], new Email($row['email']), $row['password_hash']);
    }
}
