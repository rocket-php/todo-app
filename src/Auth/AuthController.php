<?php

declare(strict_types=1);

namespace Todo\Auth;

use Rocket\Http\HttpException;
use Rocket\Http\Request;
use Rocket\Http\Response;
use Rocket\Routing\Attributes\Authorize;
use Rocket\Routing\Attributes\Controller;
use Rocket\Routing\Attributes\FromBody;
use Rocket\Routing\Attributes\Get;
use Rocket\Routing\Attributes\Middleware;
use Rocket\Routing\Attributes\Post;
use Todo\Http\Throttle;

#[Controller('/api')]
final readonly class AuthController
{
    public function __construct(private Users $users) {}

    #[Post('/register')]
    #[Middleware(Throttle::class)]
    public function register(#[FromBody] Credentials $credentials): Response
    {
        return $this->session($this->users->register($credentials), 201);
    }

    #[Post('/login')]
    #[Middleware(Throttle::class)]
    public function login(#[FromBody] Credentials $credentials): Response
    {
        $user = $this->users->authenticate($credentials)
            ?? throw new HttpException(401, 'Wrong email or password.');

        return $this->session($user, 200);
    }

    #[Post('/logout')]
    #[Authorize]
    public function logout(Request $request): void
    {
        $this->users->revokeToken((string) $request->bearerToken());
    }

    #[Get('/me')]
    #[Authorize]
    public function me(CurrentUser $currentUser): User
    {
        return $currentUser->get();
    }

    private function session(User $user, int $status): Response
    {
        return Response::json(['token' => $this->users->issueToken($user), 'user' => $user], $status);
    }
}
