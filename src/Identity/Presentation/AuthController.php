<?php

declare(strict_types=1);

namespace App\Identity\Presentation;

use App\Identity\Application\AuthService;
use App\Identity\Application\GetUserResponse;
use App\Identity\Application\LoginUserRequest;
use App\Identity\Application\LoginUserResponse;
use App\Identity\Application\RegisterUserRequest;
use App\Shared\Presentation\Throttle;
use Rocket\Http\Request;
use Rocket\Http\Response;
use Rocket\Routing\Attributes\Authorize;
use Rocket\Routing\Attributes\Controller;
use Rocket\Routing\Attributes\FromBody;
use Rocket\Routing\Attributes\Get;
use Rocket\Routing\Attributes\Middleware;
use Rocket\Routing\Attributes\Post;

#[Controller('/api')]
final readonly class AuthController
{
    public function __construct(private AuthService $auth) {}

    #[Post('/register')]
    #[Middleware(Throttle::class)]
    public function register(#[FromBody] RegisterUserRequest $request): Response
    {
        return Response::json($this->auth->register($request), 201);
    }

    #[Post('/login')]
    #[Middleware(Throttle::class)]
    public function login(#[FromBody] LoginUserRequest $request): LoginUserResponse
    {
        return $this->auth->login($request);
    }

    #[Post('/logout')]
    #[Authorize]
    public function logout(Request $request): void
    {
        $this->auth->logout((string) $request->bearerToken());
    }

    #[Get('/me')]
    #[Authorize]
    public function me(Request $request): ?GetUserResponse
    {
        $user = $request->attribute('user');

        return $user instanceof GetUserResponse ? $user : null;
    }
}
