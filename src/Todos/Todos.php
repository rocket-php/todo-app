<?php

declare(strict_types=1);

namespace Todo\Todos;

use PDO;
use Rocket\Container\Service;

/**
 * Every query is scoped by user id, so one account can never reach another's todos.
 */
#[Service]
final readonly class Todos
{
    public function __construct(private PDO $db) {}

    /**
     * @return list<Todo>
     */
    public function all(int $userId): array
    {
        return $this->select('user_id = ? ORDER BY done, due_date IS NULL, due_date, id', [$userId]);
    }

    public function find(int $userId, int $id): ?Todo
    {
        return $this->select('user_id = ? AND id = ?', [$userId, $id])[0] ?? null;
    }

    public function add(int $userId, NewTodo $new): Todo
    {
        $due = $new->dueDate?->format('Y-m-d');
        $title = trim($new->title);
        $this->db->prepare('INSERT INTO todos (user_id, title, due_date) VALUES (?, ?, ?)')
            ->execute([$userId, $title, $due]);

        return new Todo((int) $this->db->lastInsertId(), $title, $due, false);
    }

    public function change(int $userId, int $id, TodoChanges $changes): ?Todo
    {
        $this->db->prepare(
            'UPDATE todos SET title = COALESCE(?, title), done = COALESCE(?, done) WHERE user_id = ? AND id = ?',
        )->execute([
            $changes->title === null ? null : trim($changes->title),
            $changes->done === null ? null : (int) $changes->done,
            $userId,
            $id,
        ]);

        return $this->find($userId, $id);
    }

    public function remove(int $userId, int $id): bool
    {
        $delete = $this->db->prepare('DELETE FROM todos WHERE user_id = ? AND id = ?');
        $delete->execute([$userId, $id]);

        return $delete->rowCount() === 1;
    }

    /**
     * @param list<int> $parameters
     *
     * @return list<Todo>
     */
    private function select(string $where, array $parameters): array
    {
        $query = $this->db->prepare("SELECT id, title, due_date, done FROM todos WHERE {$where}");
        $query->execute($parameters);

        /** @var list<array{id: int, title: string, due_date: ?string, done: int}> $rows */
        $rows = $query->fetchAll();

        return array_map(
            static fn(array $row): Todo => new Todo($row['id'], $row['title'], $row['due_date'], $row['done'] === 1),
            $rows,
        );
    }
}
