# PHP MVC Framework

A lightweight, modern PHP MVC framework with built-in authentication, routing, and middleware support.

## Requirements

- PHP 8.1+
- Composer
- MySQL/SQLite

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy `.env.example` to `.env` and configure your database:
   ```bash
   cp .env.example .env
   ```
4. Create the database and users table:
   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(255) NOT NULL,
       email VARCHAR(255) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       role VARCHAR(50) DEFAULT 'user',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   ```
5. Point your web server to the `public` directory

## Directory Structure

```
php-mvc/
├── app/
│   ├── Controllers/     # Application controllers
│   ├── Helpers/         # Helper classes (Alert, DateHelper, ValidationHelper)
│   ├── Middlewares/     # Middleware classes (Auth, Role, Guest)
│   ├── Models/          # Database models
│   ├── Policies/        # Authorization policies
│   ├── Services/        # Business logic services
│   └── Views/           # View templates
│       ├── auth/        # Authentication views
│       ├── dashboard/   # Dashboard views
│       ├── errors/      # Error pages (403, 404, 500)
│       ├── home/        # Home page views
│       └── layouts/     # Layout templates
├── config/              # Configuration files
├── core/                # Framework core classes
│   ├── Controller.php   # Base controller
│   ├── Database.php     # Database connection
│   ├── Model.php        # Base model
│   └── Router.php       # Router with middleware support
├── public/              # Web root
│   ├── index.php        # Entry point
│   └── .htaccess        # Apache rewrite rules
├── routes/              # Route definitions
│   └── web.php          # Web routes
└── storage/             # Application storage
    ├── cache/           # Cache files
    ├── logs/            # Log files
    └── uploads/         # Uploaded files
```

## Features

### Routing

Define routes in `routes/web.php`:

```php
$router->get('/', 'HomeController@index');
$router->post('/login', 'AuthController@login');
$router->get('/dashboard', 'DashboardController@index', ['auth']);

// Dynamic routes
$router->get('/users/{id}', 'UserController@show');
```

### Middleware

Built-in middleware:
- `auth` - Requires authentication
- `role:admin,user` - Requires specific role(s)
- `guest` - Only for guests

### Controllers

```php
class UserController extends Controller
{
    public function index(): void
    {
        $users = User::all();
        $this->view('users.index', ['users' => $users]);
    }
    
    public function store(): void
    {
        $name = $this->input('name');
        $this->json(['success' => true]);
    }
}
```

### Models

```php
class User extends Model
{
    protected static string $table = 'users';
    
    public static function findByEmail(string $email): ?array
    {
        return self::findBy('email', $email);
    }
}

// Usage
$user = User::find(1);
$users = User::all();
$users = User::where('role', 'admin');
User::create(['name' => 'John', 'email' => 'john@example.com']);
User::update(1, ['name' => 'Jane']);
User::delete(1);
```

### Validation

```php
$validator = ValidationHelper::make($this->all())
    ->required('email')
    ->email('email')
    ->required('password')
    ->min('password', 8);

if ($validator->fails()) {
    Alert::error($validator->firstError());
    $this->redirect('/register');
}
```

### Flash Messages

```php
Alert::success('Operation successful!');
Alert::error('Something went wrong.');
Alert::warning('Please check your input.');
Alert::info('Did you know?');
```

## License

MIT
