# Todo app

A todo list with accounts, built on [Rocket PHP](../framework). SQLite storage, token sign-in, plain HTML and JavaScript.

```bash
composer install
composer serve        # http://127.0.0.1:8000
composer test
composer stan
```

The database is created on first use at `storage/todo.sqlite`. Copy `.env.example` to `.env` to change that or to turn on debug output.

## API

All bodies are JSON. Routes marked * need `Authorization: Bearer <token>`.

| Route | Body | Answer |
|---|---|---|
| `POST /api/register` | `email`, `password` | 201, `token` and `user` |
| `POST /api/login` | `email`, `password` | `token` and `user` |
| `POST /api/logout` * | | 204 |
| `GET /api/me` * | | The user |
| `GET /api/todos` * | | Your todos, unfinished first |
| `POST /api/todos` * | `title`, `due_date`? | 201, the todo |
| `PATCH /api/todos/{id}` * | `title`?, `done`? | The todo |
| `DELETE /api/todos/{id}` * | | 204 |

Passwords need 8 characters and at most 72 bytes. Register and login share a limit of 10 attempts a minute per address. Tokens last 30 days.

## Deploying

Run `vendor/bin/rocket cache bootstrap/app.php` after each deployment, serve it over HTTPS, and keep `storage/` writable and outside the web root.
