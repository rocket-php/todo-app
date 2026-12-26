<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rocket\Foundation\Application;
use Rocket\Http\Request;
use Rocket\Http\Response;

final class TodoAppTest extends TestCase
{
    private Application $app;

    protected function setUp(): void
    {
        putenv('DB_PATH=:memory:');
        putenv('ROCKET_NO_CACHE=1');
        $app = require __DIR__ . '/../bootstrap/app.php';
        assert($app instanceof Application);
        $this->app = $app;
    }

    /**
     * @param array<array-key, mixed>|null $json
     */
    private function call(string $method, string $uri, ?array $json = null, string $token = ''): Response
    {
        return $this->app->handle(Request::create($method, $uri, ['Authorization' => "Bearer {$token}"], $json));
    }

    private function signUp(string $email): string
    {
        $response = $this->call('POST', '/api/register', ['email' => $email, 'password' => 'correct horse']);
        self::assertSame(201, $response->status, $response->body);

        /** @var array{token: string} $session */
        $session = json_decode($response->body, true);

        return $session['token'];
    }

    public function testTodoLifecycle(): void
    {
        $token = $this->signUp('a@example.com');

        $created = $this->call('POST', '/api/todos', ['title' => ' Write docs ', 'due_date' => '2027-01-02'], $token);
        self::assertSame('{"id":1,"title":"Write docs","dueDate":"2027-01-02","done":false}', $created->body);

        $done = $this->call('PATCH', '/api/todos/1', ['done' => true], $token);
        self::assertStringContainsString('"title":"Write docs"', $done->body);
        self::assertStringContainsString('"done":true', $done->body);

        self::assertSame(204, $this->call('DELETE', '/api/todos/1', token: $token)->status);
        self::assertSame('[]', $this->call('GET', '/api/todos', token: $token)->body);
    }

    public function testUsersCannotSeeOrTouchEachOthersTodos(): void
    {
        $owner = $this->signUp('a@example.com');
        $other = $this->signUp('b@example.com');
        $this->call('POST', '/api/todos', ['title' => 'private'], $owner);

        self::assertSame('[]', $this->call('GET', '/api/todos', token: $other)->body);
        self::assertSame(404, $this->call('PATCH', '/api/todos/1', ['done' => true], $other)->status);
        self::assertSame(404, $this->call('DELETE', '/api/todos/1', token: $other)->status);
        self::assertStringContainsString('"done":false', $this->call('GET', '/api/todos', token: $owner)->body);
    }

    public function testSignInAndOut(): void
    {
        $this->signUp('a@example.com');
        $credentials = ['email' => 'A@Example.com', 'password' => 'correct horse'];

        self::assertSame(401, $this->call('POST', '/api/login', [...$credentials, 'password' => 'wrong horse'])->status);
        self::assertSame(422, $this->call('POST', '/api/register', $credentials)->status);

        /** @var array{token: string} $session */
        $session = json_decode($this->call('POST', '/api/login', $credentials)->body, true);

        self::assertSame(200, $this->call('GET', '/api/me', token: $session['token'])->status);
        self::assertSame(204, $this->call('POST', '/api/logout', token: $session['token'])->status);
        self::assertSame(401, $this->call('GET', '/api/me', token: $session['token'])->status);
    }

    public function testRejectsBadInput(): void
    {
        $token = $this->signUp('a@example.com');
        $long = ['email' => 'c@example.com', 'password' => str_repeat('ə', 40)];

        self::assertSame(422, $this->call('POST', '/api/register', $long)->status);
        self::assertSame(422, $this->call('POST', '/api/todos', ['title' => '   '], $token)->status);
        self::assertSame(401, $this->call('GET', '/api/todos')->status);
    }

    public function testSignInIsThrottled(): void
    {
        $credentials = ['email' => 'a@example.com', 'password' => 'guessing!'];

        for ($i = 0; $i < 10; $i++) {
            self::assertSame(401, $this->call('POST', '/api/login', $credentials)->status);
        }

        self::assertSame(429, $this->call('POST', '/api/login', $credentials)->status);
    }

    public function testServesThePage(): void
    {
        $response = $this->call('GET', '/');

        self::assertStringContainsString('<h1>Todos</h1>', $response->body);
        self::assertArrayHasKey('Content-Security-Policy', $response->headers);
    }
}
