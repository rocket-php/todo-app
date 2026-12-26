<?php

declare(strict_types=1);

namespace Todo\Todos;

use Rocket\Http\HttpException;
use Rocket\Http\Response;
use Rocket\Routing\Attributes\Authorize;
use Rocket\Routing\Attributes\Controller;
use Rocket\Routing\Attributes\Delete;
use Rocket\Routing\Attributes\FromBody;
use Rocket\Routing\Attributes\Get;
use Rocket\Routing\Attributes\Patch;
use Rocket\Routing\Attributes\Post;
use Todo\Auth\CurrentUser;

#[Controller('/api/todos')]
#[Authorize]
final readonly class TodoController
{
    public function __construct(private Todos $todos, private CurrentUser $currentUser) {}

    /**
     * @return list<Todo>
     */
    #[Get]
    public function index(): array
    {
        return $this->todos->all($this->currentUser->get()->id);
    }

    #[Post]
    public function store(#[FromBody] NewTodo $new): Response
    {
        return Response::json($this->todos->add($this->currentUser->get()->id, $new), 201);
    }

    #[Patch('/{id}')]
    public function update(int $id, #[FromBody] TodoChanges $changes): Todo
    {
        return $this->todos->change($this->currentUser->get()->id, $id, $changes) ?? throw $this->missing();
    }

    #[Delete('/{id}')]
    public function destroy(int $id): void
    {
        if (!$this->todos->remove($this->currentUser->get()->id, $id)) {
            throw $this->missing();
        }
    }

    private function missing(): HttpException
    {
        return new HttpException(404, 'Todo not found.');
    }
}
