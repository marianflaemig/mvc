<?php
// index.php (The single entry point)
session_start();

// 1. DEFINE BASE PATH & LOAD CONFIG
$config = require 'config.php';
define('BASE_PATH', $config['base_path']);

// 2. INCLUDE COMPOSER AUTOLOADER
require __DIR__ . '/vendor/autoload.php';

// 3. IMPORT ALL THE CLASSES WE WILL BIND
use App\core\Container;
use App\core\Router;
use App\core\Request;
use App\core\Validator;
use App\models\DBConnection;
use App\models\Product;
use App\controller\HomeController;
use App\controller\ProductController;

// 4. CREATE THE CONTAINER
$container = new Container();

// 5. BIND ALL THE RULES ("THE SERVICE PROVIDER")

// --- Bind Core Services (Singletons) ---

// Bind the config array so other services can use it
$container->bind('config', fn() => $config);

// Bind the DBConnection as a singleton. This function will only run ONCE.
$container->singleton(DBConnection::class, function(Container $c) {
    return new DBConnection($c->resolve('config')['database']);
});

// Bind the Request as a singleton.
$container->singleton(Request::class, fn() => new Request());

// --- Bind Models (Factories) ---

// Bind the Product model. It needs the DBConnection.
$container->bind(Product::class, function(Container $c) {
    // The container resolves the singleton DBConnection automatically
    return new Product($c->resolve(DBConnection::class));
});

// --- Bind Controllers (Factories) ---

// Bind the Validator (it's stateless, so a normal factory is fine)
$container->bind(Validator::class, fn() => new Validator());

// Bind the HomeController. It has no dependencies.
$container->bind(HomeController::class, fn() => new HomeController());

// Bind the ProductController. The container will resolve its dependencies.
$container->bind(ProductController::class, function(Container $c) {
    return new ProductController(
        $c->resolve(Product::class),    // Resolves the Product model
        $c->resolve(Validator::class) // Resolves the Validator
    );
});

// Bind the Router.
$container->bind(Router::class, function(Container $c) {
    return new Router(BASE_PATH, $c);
});

// 6. DEFINE ROUTES (using class names, not instances)
$router = $container->resolve(Router::class);

// GET Routes
$router->get('/', [HomeController::class, 'home']);
$router->get('/home', [HomeController::class, 'home']);
$router->get('/products', [ProductController::class, 'productList']);
$router->get('/products/new', [ProductController::class, 'newProductForm']);

// POST Routes
$router->post('/products/save', [ProductController::class, 'saveProduct']);
$router->post('/products/delete', [ProductController::class, 'deleteProduct']);
$router->post('/products/update', [ProductController::class, 'updateProduct']);
$router->post('/products/updateForm', [ProductController::class, 'updateProductForm']);


// 7. DISPATCH THE REQUEST
$router->dispatch();
