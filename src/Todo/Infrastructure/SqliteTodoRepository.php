<?php

declare(strict_types=1);

namespace App\Todo\Infrastructure;

use App\Todo\Domain\Todo;
use App\Todo\Domain\TodoNotFound;
use App\Todo\Domain\TodoRepository;
use App\Todo\Domain\TodoTitle;
use DateTimeImmutable;
use PDO;
use Rocket\Container\Bind;
use Rocket\Container\Service;

/**
 * @phpstan-type Row array{id: int, user_id: int, title: string, due_date: ?string, done: int}
 */
#[Service]
#[Bind(TodoRepository::class)]
final readonly class SqliteTodoRepository implements TodoRepository
{
    public function __construct(private PDO $db) {}

    public function allOwnedBy(int $ownerId): array
    {
        $query = $this->db->prepare(
            'SELECT * FROM todos WHERE user_id = ? ORDER BY done, due_date IS NULL, due_date, id',
        );
        $query->execute([$ownerId]);

        /** @var list<Row> $rows */
        $rows = $query->fetchAll();

        return array_map($this->hydrate(...), $rows);
    }

    public function getOwnedBy(int $ownerId, int $id): Todo
    {
        $query = $this->db->prepare('SELECT * FROM todos WHERE user_id = ? AND id = ?');
        $query->execute([$ownerId, $id]);

        /** @var Row|false $row */
        $row = $query->fetch();

        return $row === false ? throw new TodoNotFound() : $this->hydrate($row);
    }

    public function save(Todo $todo): Todo
    {
        return $todo->id === null ? $this->insert($todo) : $this->update($todo);
    }

    public function remove(Todo $todo): void
    {
        $this->db->prepare('DELETE FROM todos WHERE user_id = ? AND id = ?')->execute([$todo->ownerId, $todo->id]);
    }

    private function insert(Todo $todo): Todo
    {
        $this->db->prepare('INSERT INTO todos (user_id, title, due_date, done) VALUES (?, ?, ?, ?)')->execute([
            $todo->ownerId,
            $todo->title()->value,
            $todo->dueDate?->format('Y-m-d'),
            (int) $todo->isDone(),
        ]);

        return new Todo(
            (int) $this->db->lastInsertId(),
            $todo->ownerId,
            $todo->title(),
            $todo->dueDate,
            $todo->isDone(),
        );
    }

    private function update(Todo $todo): Todo
    {
        $this->db->prepare('UPDATE todos SET title = ?, done = ? WHERE user_id = ? AND id = ?')
            ->execute([$todo->title()->value, (int) $todo->isDone(), $todo->ownerId, $todo->id]);

        return $todo;
    }

    /**
     * @param Row $row
     */
    private function hydrate(array $row): Todo
    {
        return new Todo(
            $row['id'],
            $row['user_id'],
            new TodoTitle($row['title']),
            $row['due_date'] === null ? null : new DateTimeImmutable($row['due_date']),
            $row['done'] === 1,
        );
    }
}
