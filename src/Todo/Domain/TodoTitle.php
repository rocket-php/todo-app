<?php

declare(strict_types=1);

namespace App\Todo\Domain;

final readonly class TodoTitle
{
    public const int MAX_LENGTH = 200;

    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '' || mb_strlen($value) > self::MAX_LENGTH) {
            throw new InvalidTodoTitle('A title needs 1 to ' . self::MAX_LENGTH . ' characters.');
        }

        $this->value = $value;
    }
}
