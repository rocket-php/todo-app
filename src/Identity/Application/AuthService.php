<?php

declare(strict_types=1);

namespace App\Identity\Application;

use App\Identity\Domain\Email;
use App\Identity\Domain\EmailAlreadyRegistered;
use App\Identity\Domain\InvalidCredentials;
use App\Identity\Domain\PasswordHasher;
use App\Identity\Domain\TokenRepository;
use App\Identity\Domain\User;
use App\Identity\Domain\UserRepository;
use DateTimeImmutable;
use Rocket\Validation\ValidationException;

final readonly class AuthService
{
    private const string TOKEN_LIFETIME = '+30 days';

    public function __construct(
        private UserRepository $users,
        private TokenRepository $tokens,
        private PasswordHasher $passwords,
    ) {}

    public function register(RegisterUserRequest $request): RegisterUserResponse
    {
        try {
            $user = $this->users->add(
                new User(null, new Email($request->email), $this->passwords->hash($request->password)),
            );
        } catch (EmailAlreadyRegistered) {
            throw new ValidationException(['email' => 'email is already registered']);
        }

        return new RegisterUserResponse($this->issueToken($user), GetUserResponse::from($user));
    }

    public function login(LoginUserRequest $request): LoginUserResponse
    {
        $user = $this->users->findByEmail(new Email($request->email));

        if (!$this->passwords->verify($request->password, $user?->passwordHash) || $user === null) {
            throw new InvalidCredentials();
        }

        return new LoginUserResponse($this->issueToken($user), GetUserResponse::from($user));
    }

    public function userForToken(string $token): ?User
    {
        $userId = $this->tokens->findUserId($this->fingerprint($token), new DateTimeImmutable());

        return $userId === null ? null : $this->users->findById($userId);
    }

    public function logout(string $token): void
    {
        $this->tokens->remove($this->fingerprint($token));
    }

    private function issueToken(User $user): string
    {
        $token = bin2hex(random_bytes(32));
        $this->tokens->add($this->fingerprint($token), (int) $user->id, new DateTimeImmutable(self::TOKEN_LIFETIME));

        return $token;
    }

    private function fingerprint(string $token): string
    {
        return hash('sha256', $token);
    }
}
