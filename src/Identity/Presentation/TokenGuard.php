<?php

declare(strict_types=1);

namespace App\Identity\Presentation;

use App\Identity\Application\AuthService;
use App\Identity\Application\GetUserResponse;
use Rocket\Container\Bind;
use Rocket\Container\Lifetime;
use Rocket\Container\Service;
use Rocket\Http\Guard;
use Rocket\Http\HttpException;
use Rocket\Http\Request;

#[Service(Lifetime::Scoped)]
#[Bind(Guard::class)]
final readonly class TokenGuard implements Guard
{
    public function __construct(private AuthService $auth, private CurrentUser $currentUser) {}

    public function authorize(Request $request, array $abilities): Request
    {
        $token = $request->bearerToken();
        $user = $token === null ? null : $this->auth->userForToken($token);

        if ($user === null) {
            throw new HttpException(401, 'Please sign in.');
        }

        $this->currentUser->signIn((int) $user->id);

        return $request->withAttribute('user', GetUserResponse::from($user));
    }
}
