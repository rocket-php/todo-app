<?php

declare(strict_types=1);

namespace Todo\Auth;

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
    public function __construct(private Users $users, private CurrentUser $currentUser) {}

    public function authorize(Request $request, array $abilities): Request
    {
        $token = $request->bearerToken();
        $user = $token === null ? null : $this->users->findByToken($token);

        $this->currentUser->signIn($user ?? throw new HttpException(401, 'Please sign in.'));

        return $request;
    }
}
