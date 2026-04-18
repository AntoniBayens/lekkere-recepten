<?php

declare(strict_types=1);

use App\Database\RecipeDataMapper;
use App\Database\RecipeRepository;
use App\Database\UserRepository;
use App\Kernel\AppKernel;
use App\Kernel\CreateRecipeKernel;
use App\Kernel\HomeKernel;
use App\Kernel\LoginKernel;
use App\Kernel\LogoutKernel;
use App\Kernel\RecipeKernel;
use App\Kernel\RegisterKernel;
use Framework\AccessControl\Authentication;
use Framework\AccessControl\AuthenticationInterface;
use Framework\AccessControl\Authorization;
use Framework\AccessControl\AuthorizationInterface;
use Framework\AccessControl\Firewall;
use Framework\AccessControl\FirewallInterface;
use Framework\AccessControl\UserProviderInterface;
use Framework\Container\IoCContainer;
use Framework\Database\ConnectionInterface;
use Framework\Database\IdentityMap;
use Framework\Database\SqliteConnection;
use Framework\Http\Session;
use Framework\Http\SessionInterface;
use Framework\Kernel\AuthenticationMiddleware;
use Framework\Kernel\FirewallMiddleware;
use Framework\Kernel\KernelInterface;
use Framework\Routing\Router;
use Framework\Routing\RouterInterface;
use Framework\Templating\TemplateEngine;
use Framework\Templating\TemplateEngineInterface;

$container = new IoCContainer();

// simpele configuratie
$container->registerString('template_dir', __DIR__ . '/../templates');
$container->registerString('db_file', __DIR__ . '/../database/database.db');

// template engine
$container->registerService(
    TemplateEngineInterface::class,
    TemplateEngine::class,
    true,
    [
        'templateDirectory' => '@template_dir',
    ]
);

// database verbinding
$container->registerService(
    ConnectionInterface::class,
    SqliteConnection::class,
    true,
    [
        'file' => '@db_file',
    ]
);

// session
$container->registerService(SessionInterface::class, Session::class);

// database / repositories
$container->registerService(IdentityMap::class);
$container->registerService(RecipeDataMapper::class);
$container->registerService(RecipeRepository::class);
$container->registerService(UserRepository::class);

// user provider voor authentication
$container->registerService(
    UserProviderInterface::class,
    UserRepository::class
);

// access control
$container->registerService(
    AuthenticationInterface::class,
    Authentication::class
);

$container->registerService(
    AuthorizationInterface::class,
    Authorization::class
);

$container->registerService(
    FirewallInterface::class,
    Firewall::class
);

// middleware
$container->registerService(AuthenticationMiddleware::class);
$container->registerService(FirewallMiddleware::class);

// kernels / controllers
$container->registerService(HomeKernel::class);
$container->registerService(RecipeKernel::class);
$container->registerService(CreateRecipeKernel::class);
$container->registerService(LoginKernel::class);
$container->registerService(LogoutKernel::class);
$container->registerService(RegisterKernel::class);

// router
$container->registerService(
    RouterInterface::class,
    Router::class,
    true,
    [
        'routes' => [
            [
                'method' => 'GET',
                'pattern' => '#^/$#',
                'handler' => fn($request) => $container->get(HomeKernel::class)->handle($request),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/recipe$#',
                'handler' => fn($request) => $container->get(RecipeKernel::class)->handle($request),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/create$#',
                'handler' => fn($request) => $container->get(CreateRecipeKernel::class)->handle($request),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/create$#',
                'handler' => fn($request) => $container->get(CreateRecipeKernel::class)->handle($request),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/login$#',
                'handler' => fn($request) => $container->get(LoginKernel::class)->handle($request),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/login$#',
                'handler' => fn($request) => $container->get(LoginKernel::class)->handle($request),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/logout$#',
                'handler' => fn($request) => $container->get(LogoutKernel::class)->handle($request),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/register$#',
                'handler' => fn($request) => $container->get(RegisterKernel::class)->handle($request),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/register$#',
                'handler' => fn($request) => $container->get(RegisterKernel::class)->handle($request),
            ],
        ],
    ]
);

// app kernel
$container->registerService(
    KernelInterface::class,
    AppKernel::class,
    true,
    [
        'router' => '@' . RouterInterface::class,
        'templateEngine' => '@' . TemplateEngineInterface::class,
        'middleware' => [
            '@' . AuthenticationMiddleware::class,
            '@' . FirewallMiddleware::class,
        ],
    ]
);

return $container->get(KernelInterface::class);