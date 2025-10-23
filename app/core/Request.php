<?php
// app/core/Request.php

namespace App\core;

class Request {

    /**
     * Get the request method (GET, POST, ...)
     * @return string
     */
    public function getMethod(): string {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    /**
     * Check if request is POST
     * @return bool
     */
    public function isPost(): bool {
        return $this->getMethod() == 'POST';
    }

    /**
     * Get a value from $_POST data
     * @param string $key The key to retrieve.
     * @param mixed $default The default value if the key doesnt exist.
     * @return mixed
     */
    public function post(string $key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get a value from $_GET data
     * @param string $key The key to retrieve.
     * @param mixed $default The default value if the key doesnt exist.
     * @return mixed
     */
    public function get(string $key, $default = null) {
        return $GET[$key] ?? $default;
    }

}