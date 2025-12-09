# Simple Framework

A simple web framework built from scratch based on the "Building Your Own Web Framework" series.

## Features

- **Request/Response handling**: Clean abstraction over HTTP requests and responses
- **Dependency Injection Container**: Automatic dependency resolution using PHP reflections
- **Routing**: Support for both static routes (`/about`) and dynamic routes (`/users/{id}`)
- **Repository Pattern**: Simple data access layer with mocked database
- **NoSQL-like Storage**: In-memory associative array storage (no real database)

## Structure

```
simpleframework/
├── src/
│   ├── Http/              # Request/Response classes
│   ├── Routing/           # Router, Route, MatchedRoute
│   ├── Database/          # MockDatabase (NoSQL-like storage)
│   ├── Repository/        # Repository pattern implementation
│   ├── Controller/        # Example controllers
│   ├── Container.php      # DI Container
│   └── Kernel.php         # Main framework kernel
├── config/
│   ├── services.php       # DI container configuration
│   └── routes.php         # Route definitions
├── public/
│   └── index.php          # Entry point
└── composer.json
```

## Installation

```bash
cd simpleframework
composer install
```

## Usage

### Running the Framework

Point your web server to the `public/` directory, or use PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

### Available Routes

- `GET /` - Home page
- `GET /about` - About page
- `GET /users` - List all users
- `GET /users/{id}` - Show user by ID
- `GET /posts` - List all posts
- `GET /posts/{slug}` - Show post by slug

### Example Requests

```bash
# Home page
curl http://localhost:8000/

# About page
curl http://localhost:8000/about

# List users
curl http://localhost:8000/users

# Get user by ID
curl http://localhost:8000/users/1

# List posts
curl http://localhost:8000/posts

# Get post by slug
curl http://localhost:8000/posts/first-post
```

## Mock Database

The framework uses a simple in-memory database (`MockDatabase`) that stores data in associative arrays. It provides simple methods like:

- `find($table, $field, $value)` - Find one record
- `findAll($table)` - Find all records
- `findBy($table, $field, $value)` - Find multiple records
- `insert($table, $data)` - Insert a record
- `update($table, $field, $value, $data)` - Update a record
- `delete($table, $field, $value)` - Delete a record

## Repository Pattern

Repositories extend the base `Repository` class and provide a clean interface to access data:

```php
class UserRepository extends Repository
{
    protected string $table = 'users';
}

// Usage in controller
$user = $this->userRepository->find('1');
$users = $this->userRepository->findAll();
```

## Adding New Routes

Edit `config/routes.php`:

```php
$router->addRoute(new Route('/new-route', 'GET', NewController::class, 'action'));
```

## Adding New Controllers

1. Create a controller class in `src/Controller/`
2. Inject dependencies via constructor (DI container will resolve them)
3. Add routes in `config/routes.php`

Example:

```php
class NewController
{
    public function __construct(
        private SomeService $service
    ) {}

    public function action(Request $request, array $params): Response
    {
        return new Response('Hello World', 200);
    }
}
```

