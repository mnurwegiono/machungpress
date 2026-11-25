<?php

class Csrf {
    /**
     * Generate and store a CSRF token in the session if it doesn't exist
     */
    public static function generateToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validate the provided token against the one in session
     */
    public static function validateToken($token) {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }

    /**
     * Return the hidden input field for forms
     */
    public static function getInputField() {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Validate the POST request
     */
    public static function validatePost() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !self::validateToken($_POST['csrf_token'])) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Validasi keamanan gagal. Silakan coba lagi.'];
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }
        }
    }
}
