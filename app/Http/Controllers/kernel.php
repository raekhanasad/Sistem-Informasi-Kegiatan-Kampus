protected $routeMiddleware = [
    'auth.session' => \App\Http\Middleware\AuthSession::class,
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
