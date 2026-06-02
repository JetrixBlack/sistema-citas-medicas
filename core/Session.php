<?php
/**
 * Sistema de Citas Médicas - Session Management
 */

class Session {
    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key) {
        return $_SESSION[$key] ?? null;
    }

    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }

    public static function isLoggedIn() {
        return self::get('user_id') !== null;
    }

    public static function checkRole($role) {
        return self::get('user_role') === $role;
    }

    public static function validateCSRF($token) {
        return hash_equals(self::get('csrf_token') ?? '', $token);
    }

    public static function setFlash($key, $message) {
        self::init();
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash($key) {
        self::init();
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }

    public static function hasFlash($key) {
        self::init();
        return isset($_SESSION['flash'][$key]);
    }
}

