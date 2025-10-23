<?php

// app/core/Container.php
namespace App\core;

class Container {

    /**
     * @var array Stores the "bindings" (rules) for how to build classes.
     */
    protected $bindings = [];

    /**
     * @var array Stores shared "singleton" instances.
     */
    protected $instances = [];

    /**
     * Bind a new rule into the container.
     * 
     * @param string $key The class name (e.g., App\models\Product::class)
     * @param \Closure $resolver A function that builds the object.
     * @param bool $singleton Wheter this should be a "singleton" (shared instance)
     */
    public function bind(string $key, \Closure $resolver, bool $singleton = false) {
        $this->bindings[$key] = [
            'resolver' => $resolver,
            'singleton' => $singleton
        ];
    }

    /**
     * Bind a new "singleton" (shared) instance
     * @param string $key The class name (e.g., App\models\Product::class)
     * @param \Closure $resolver A function that builds the object.
     */
    public function singleton(string $key, \Closure $resolver) {
        $this->bind($key, $resolver, true);
    }

    /**
     * "Resolve" (build or get) an object from the container
     * 
     * @param string $key The class name to build.
     * @return mixed The resolved object.
     * @throws \Exception if the class cannot be resolved.
     */
    public function resolve(string $key) {
        // If we have a shared instance, return it immediately.
        if (isset($this->instances[$key])) {
            return $this->instances[$key];
        }

        // if we dont have a rule for this key, throw an error.
        if (!isset($this->bindings[$key])) {
            throw new \Exception("No binding found for {$key}");
        }

        $binding = $this->bindings[$key];
        $resolver = $binding['resolver'];

        // Call the stored function to build the object.
        // We pass the container itself so the factory can reslve *other* dependencies.
        $object = $resolver($this);

        // If this is a singleton, stoer it for the next time.
        if ($binding['singleton']) {
            $this->instances[$key] = $object;
        } 

        return $object;
    }

}