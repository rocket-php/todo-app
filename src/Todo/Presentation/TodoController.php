<?php

declare(strict_types=1);

namespace App\Todo\Presentation;

use App\Identity\Presentation\CurrentUser;
use App\Todo\Application\CreateTodoRequest;
use App\Todo\Application\ListTodoResponse;
use App\Todo\Application\TodoService;
use App\Todo\Application\UpdateTodoRequest;
use App\Todo\Application\UpdateTodoResponse;
use Rocket\Http\Response;
use Rocket\Routing\Attributes\Authorize;
use Rocket\Routing\Attributes\Controller;
use Rocket\Routing\Attributes\Delete;
use Rocket\Routing\Attributes\FromBody;
use Rocket\Routing\Attributes\Get;
use Rocket\Routing\Attributes\Patch;
use Rocket\Routing\Attributes\Post;

#[Controller('/api/todos')]
#[Authorize]
final readonly class TodoController
{
    public function __construct(private TodoService $todos, private CurrentUser $user) {}

    #[Get]
    public function index(): ListTodoResponse
    {
        return $this->todos->list($this->user->id());
    }

    #[Post]
    public function store(#[FromBody] CreateTodoRequest $request): Response
    {
        return Response::json($this->todos->create($this->user->id(), $request), 201);
    }

    #[Patch('/{id}')]
    public function update(int $id, #[FromBody] UpdateTodoRequest $request): UpdateTodoResponse
    {
        return $this->todos->update($this->user->id(), $id, $request);
    }

    #[Delete('/{id}')]
    public function destroy(int $id): void
    {
        $this->todos->delete($this->user->id(), $id);
    }
}
