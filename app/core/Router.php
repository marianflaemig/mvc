<?php
// app/core/Router.php
namespace App\core;

class Router {
    /**
     * @var array Stores all registered routes.
     * Structure: ['GET' => ['uri' => 'handler']], ['POST' => [...]]
     */
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    /**
     * @var string The base path of the application (e.g. '/mvc').
     */
    protected $base_path;

    
    /**
     * @var \Container Container property to resolve dependencies.
     */
    protected Container $container;

    /**
     * Constructor.
     * @param string $base_path
     */
    public function __construct(string $base_path, Container $container) {
        $this->base_path = $base_path;
        $this->container = $container;
    }

    /**
     * Add a route to the routing table.
     * @param string $method The HTTP method (GET, POST).
     * @param string $uri The URI pattern.
     * @param array $handler The controller instance and the handler name.
     */
    public function add(string $method, string $uri, array $handler) {
        // Normalize the URI by removing leading/trailing slashes
        $uri = trim($uri, '/');
        $this->routes[$method][$uri] = $handler;
    }

    /**
     * Shortcut to add a GET route.
     * @param string $uri The URI pattern.
     * @param array $handler The methd name on the controller to excecute.
     */
    public function get(string $uri, array $handler) {
        $this->add('GET', $uri, $handler);
    }

    /**
     * Shortcut to add a POST route.
     * @param string $uri The URI pattern.
     * @param array $handler The methd name on the controller to excecute.
     */
    public function post(string $uri, array $handler) {
        $this->add('POST', $uri, $handler);
    }

    /**
     * Finds the correct route and calls its handler.
     */
    public function dispatch() {

        $request = $this->container->resolve(Request::class);

        // Get the request method and URI
        $method = $request->getMethod();
        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // --- Path Cleaning ---
        $path = $request_uri;
        if (strpos($path, $this->base_path) === 0) {
            $path = substr($path, strlen($this->base_path));
        }
        $path = trim($path, '/');
        // --- End Path Cleaning ---

        // Look for a match in the routes table
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];

            $controller_class = $handler[0];
            $handler_method = $handler[1];

            $controller_instance = $this->container->resolve($controller_class);

            // check if method exists in controller
            if (method_exists($controller_instance, $handler_method)) {
                // call contoller method
                $controller_instance->{$handler_method}($request);
            } else {
                // This is a server error (bad configuration).
                $this->handle500("Handler method '{$handler_method}' does not exist");
            }
        } else {
            // Check if route exists for a different method
            if($this->routeExistsForOtherMethod($path)) {
                $this->handle405();
            } else {
                $this->handle404($path);
            }
        }
    }

    /**
     * Checks if URI is definded for any method
     * @param string $path
     * @return bool
     */
    private function routeExistsForOtherMethod($path) {
        foreach ($this->routes as $method_routes) {
            if (isset($method_routes[$path])) {
                return true;
            }
        }
        return false;
    }

    // --- Error handlers ---
    public function handle404(string $path) {
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404 Not Found</h1>";
        echo "<p>No controller action found for path: /$path</p>";

    }

    public function handle405() {
        header("HTTP/1.0 405 Method Not Allowed");
        echo "<h1>405 Method Not Allowed</h1>";        
    }

    public function handle500(string $message) {
        header("HTTP/1.0 500 Internal Server Error");
        echo "<h1>500 Internal Server Error</h1>";
        echo "<p>{$message}</p>";

    }
}