<?php

//app/core/Validator.php
namespace App\core;

class Validator {

    /**
     * @var array Stores any error messages.
     */
    private $errors = [];

    /**
     * Internal hleper to ensure the key is valid.
     * @param string $key
     * @return bool 
     */
    private function validateKey(string $key): bool {
        if(empty(trim($key))) {
            $this->errors['validator_config_error'] = "A validation field name was left empty.";
            return false;
        }
        return true;
    }

    /**
     * Validate a string value
     * @param string $value The string to check.
     * @param string $key The name of the field (e.g., 'Product Name').
     * @param int $min The minimum length.
     * @param int $max The maximum length.
     * @return $this
     */
    public function string(string $value, string $key, int $min = 1, int $max = 255): self {

        // Stop if the key is bad or this field already has an error
        if(!$this->validateKey($key) || isset($this->errors[$key])) {
            return $this;
        }

        $value = trim($value);

        if (empty($value)) {
            $this->errors[$key] = "{$key} is required.";
        } elseif (strlen($value) < $min) {
            $this->errors[$key] = "{$key} must be at least {$min} charactrers.";
        } elseif (strlen($value) > $max) {
            $this->errors[$key] = "{$key} must be no more than {$max} charactrers.";
        }

        return $this; // Allows for chaining methods        
    }

        /**
     * Validate a niumber is a certain minimum value
     * @param string $value The string to check.
     * @param string $key The name of the field (e.g., 'Product Name').
     * @param int $min The minimum length.
     * @param int $max The maximum length.
     * @return $this
     */
    public function number(float $value, string $key, float $min = 0): self {

        // Stop if the key is bad or this field already has an error
        if(!$this->validateKey($key) || isset($this->errors[$key])) {
            return $this;
        }

        $value = trim($value);

        if ($value <= $min) {
            $this->errors[$key] = "{$key} must be greater than {$min}.";
        }

        return $this; // Allows for chaining methods        
    }

    /**
     * Checks if any errors were found.
     * @return bool
     */
    public function fails(): bool {
        return !empty($this->erors);
    }

    /**
     * Get all errors
     * @return array
     */
    public function getErrors(): array {
        return $this->errors;
    }

    /**
     * Get the first error message.
     * @return string|null 
     */
    public function getFirstError(): ?string {
        return reset($this->errors) ?: null;
    }
}