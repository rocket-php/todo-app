<?php

declare(strict_types=1);

namespace App\Todo\Application;

use App\Todo\Domain\Todo;
use App\Todo\Domain\TodoRepository;
use App\Todo\Domain\TodoTitle;

final readonly class TodoService
{
    public function __construct(private TodoRepository $todos) {}

    public function list(int $ownerId): ListTodoResponse
    {
        return new ListTodoResponse($this->todos->allOwnedBy($ownerId));
    }

    public function create(int $ownerId, CreateTodoRequest $request): CreateTodoResponse
    {
        $todo = new Todo(null, $ownerId, new TodoTitle($request->title), $request->dueDate);

        return CreateTodoResponse::from($this->todos->save($todo));
    }

    public function update(int $ownerId, int $id, UpdateTodoRequest $request): UpdateTodoResponse
    {
        $todo = $this->todos->getOwnedBy($ownerId, $id);

        if ($request->title !== null) {
            $todo->rename(new TodoTitle($request->title));
        }

        match ($request->done) {
            true => $todo->complete(),
            false => $todo->reopen(),
            null => null,
        };

        return UpdateTodoResponse::from($this->todos->save($todo));
    }

    public function delete(int $ownerId, int $id): void
    {
        $this->todos->remove($this->todos->getOwnedBy($ownerId, $id));
    }
}
