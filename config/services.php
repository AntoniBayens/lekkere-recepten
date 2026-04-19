<?php

declare(strict_types=1);

use App\Database\RecipeDataMapper;
use App\Database\RecipeRepository;
use App\Database\UserRepository;
use App\Kernel\AppKernel;
use App\Kernel\CreateRecipeKernel;
use App\Kernel\DeleteRecipeKernel;
use App\Kernel\EditRecipeKernel;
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
use Framework\Database\DataMapperInterface;
use Framework\Database\IdentityMap;
use Framework\Database\IdentityMapInterface;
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

// templates en database locatie
$container->registerString('template_dir', __DIR__ . '/../templates');
$container->registerString('db_file', __DIR__ . '/../database/database.db');

// template engine en database connectie
$container->registerService(
    TemplateEngineInterface::class,
    TemplateEngine::class,
    true,
    ['templateDirectory' => '@template_dir']
);

$container->registerService(
    ConnectionInterface::class,
    SqliteConnection::class,
    true,
    ['file' => '@db_file']
);

$container->registerService(SessionInterface::class, Session::class, true);

// database services
$container->registerService(IdentityMap::class);
$container->registerService(RecipeDataMapper::class);

$container->registerService(
    DataMapperInterface::class,
    RecipeDataMapper::class,
    true
);

$container->registerService(
    IdentityMapInterface::class,
    IdentityMap::class,
    true
);

$container->registerService(RecipeRepository::class);
$container->registerService(UserRepository::class);

$container->registerService(
    UserProviderInterface::class,
    UserRepository::class,
    true
);

// login en rechten
$container->registerService(
    AuthenticationInterface::class,
    Authentication::class,
    true,
    [
        'userProvider' => '@' . UserProviderInterface::class,
        'session' => '@' . SessionInterface::class,
    ]
);

$container->registerService(
    AuthorizationInterface::class,
    Authorization::class,
    true
);

$container->registerService(
    FirewallInterface::class,
    Firewall::class,
    true
);

// middleware
$container->registerService(AuthenticationMiddleware::class);
$container->registerService(FirewallMiddleware::class);

// kernels / controllers
$container->registerService(HomeKernel::class);
$container->registerService(RecipeKernel::class);
$container->registerService(CreateRecipeKernel::class);
$container->registerService(EditRecipeKernel::class);
$container->registerService(DeleteRecipeKernel::class);
$container->registerService(LoginKernel::class);
$container->registerService(LogoutKernel::class);
$container->registerService(RegisterKernel::class);

// router met alle routes
$container->registerService(
    RouterInterface::class,
    Router::class,
    true,
    [
        'routes' => [
            [
                'method' => 'GET',
                'pattern' => '#^/$#',
                'handler' => fn($req) => $container->get(HomeKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/recipe$#',
                'handler' => fn($req) => $container->get(RecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/create$#',
                'handler' => fn($req) => $container->get(CreateRecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/create$#',
                'handler' => fn($req) => $container->get(CreateRecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/edit/(?<id>\d+)$#',
                'handler' => fn($req) => $container->get(EditRecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/edit/(?<id>\d+)$#',
                'handler' => fn($req) => $container->get(EditRecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/delete/(?<id>\d+)$#',
                'handler' => fn($req) => $container->get(DeleteRecipeKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/login$#',
                'handler' => fn($req) => $container->get(LoginKernel::class)->handle($req),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/login$#',
                'handler' => fn($req) => $container->get(LoginKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/logout$#',
                'handler' => fn($req) => $container->get(LogoutKernel::class)->handle($req),
            ],
            [
                'method' => 'GET',
                'pattern' => '#^/register$#',
                'handler' => fn($req) => $container->get(RegisterKernel::class)->handle($req),
            ],
            [
                'method' => 'POST',
                'pattern' => '#^/register$#',
                'handler' => fn($req) => $container->get(RegisterKernel::class)->handle($req),
            ],
        ],
    ]
);

// hoofd kernel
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

return $container;