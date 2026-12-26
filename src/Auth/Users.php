<?php

declare(strict_types=1);

namespace Todo\Auth;

use PDO;
use PDOException;
use Rocket\Container\Service;
use Rocket\Validation\ValidationException;

#[Service]
final readonly class Users
{
    private const int TOKEN_LIFETIME = 60 * 60 * 24 * 30;

    /**
     * Verified against for unknown emails, so response time does not reveal which ones are registered.
     */
    private const string UNKNOWN_USER_HASH = '$2y$12$CRP30fvjAP2l0Q9NilE6/eDkKdPDw34nR42XWAPE6ZZPj9cFNTQsa';

    public function __construct(private PDO $db) {}

    public function register(Credentials $credentials): User
    {
        $email = mb_strtolower($credentials->email);

        try {
            $this->db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
                ->execute([$email, password_hash($credentials->password, PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            throw $e->getCode() === '23000'
                ? new ValidationException(['email' => 'email is already registered'])
                : $e;
        }

        return new User((int) $this->db->lastInsertId(), $email);
    }

    public function authenticate(Credentials $credentials): ?User
    {
        $query = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $query->execute([mb_strtolower($credentials->email)]);

        /** @var array{id: int, email: string, password_hash: string}|false $row */
        $row = $query->fetch();

        $hash = $row === false ? self::UNKNOWN_USER_HASH : $row['password_hash'];

        return password_verify($credentials->password, $hash) && $row !== false
            ? new User($row['id'], $row['email'])
            : null;
    }

    public function issueToken(User $user): string
    {
        $token = bin2hex(random_bytes(32));
        $this->db->prepare('INSERT INTO tokens (hash, user_id, expires_at) VALUES (?, ?, ?)')
            ->execute([hash('sha256', $token), $user->id, time() + self::TOKEN_LIFETIME]);

        return $token;
    }

    public function findByToken(string $token): ?User
    {
        $query = $this->db->prepare(
            'SELECT users.id, users.email FROM tokens JOIN users ON users.id = tokens.user_id
             WHERE tokens.hash = ? AND tokens.expires_at > ?',
        );
        $query->execute([hash('sha256', $token), time()]);

        /** @var array{id: int, email: string}|false $row */
        $row = $query->fetch();

        return $row === false ? null : new User($row['id'], $row['email']);
    }

    public function revokeToken(string $token): void
    {
        $this->db->prepare('DELETE FROM tokens WHERE hash = ?')->execute([hash('sha256', $token)]);
    }
}
