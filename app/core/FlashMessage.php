<?php
// app/core/FlashMessage.php
namespace App\core;

class FlashMessage {

    private static $key = 'flash_message';

    /**
     * Set new flash message.
     * @param sting $message The message to store.
     */
    public static function set(string $message) {
        if (!isset($_SESSION)) {
            session_start();
        }
        $_SESSION[self::$key] = $message;
    }

    /**
     * Get the flash message and clear it from the session.
     * @return string|null The message, or null if not set.
     */
    public static function get(): ?string {
        if (!isset($_SESSION)) {
            session_start();
        }

        $message = $_SESSION[self::$key] ?? null;
        unset($_SESSION[self::$key]);
        return $message;
    }

    /**
     * Check if a flash message is set.
     */
    public static function has(): bool {
        if (!isset($_SESSION)) {
            session_start();
        }

        return isset($_SESSION[self::$key]);
    }

    /**
     * A heler to get the message and wrap it in HTML.
     * This is what your template will call.
     */
    public static function display() {
        if (self::has()) {
            $message = self::get();
            echo '<div class="success-message">' . htmlspecialchars($message) . '</div>';
        }
    }
}