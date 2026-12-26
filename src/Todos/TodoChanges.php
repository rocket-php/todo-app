<?php

declare(strict_types=1);

namespace Todo\Todos;

use Rocket\Validation\Rules\Length;
use Rocket\Validation\Rules\Pattern;

final readonly class TodoChanges
{
    public function __construct(
        #[Length(max: 200), Pattern('/\S/', 'cannot be blank')]
        public ?string $title = null,
        public ?bool $done = null,
    ) {}
}
