<?php
/**
 * Authentication Helper
 * Session and authentication management
 */

class Auth {
    
    private static $sessionStarted = false;
    
    /**
     * Start session if not already started
     */
    private static function startSession() {
        if (!self::$sessionStarted && session_status() === PHP_SESSION_NONE) {
            session_start();
            self::$sessionStarted = true;
        }
    }
    
    /**
     * Login user
     */
    public static function login($user) {
        self::startSession();
        
        error_log("Auth::login - Session ID: " . session_id());
        error_log("Auth::login - User ID: " . $user['id']);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_status'] = $user['status'] ?? 'active';
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        error_log("Auth::login - Session data set: " . json_encode($_SESSION));
        
        // Generate CSRF token
        self::generateCsrfToken();
        
        return true;
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        self::startSession();
        
        $_SESSION = [];
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 42000, '/');
        }
        
        session_destroy();
        self::$sessionStarted = false;
        
        return true;
    }
    
    /**
     * Check if user is logged in
     */
    public static function check() {
        self::startSession();
        $result = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
        error_log("Auth::check - Session ID: " . session_id() . ", Result: " . ($result ? 'true' : 'false'));
        error_log("Auth::check - Session data: " . json_encode($_SESSION));
        return $result;
    }
    
    /**
     * Get current user ID
     */
    public static function id() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user data
     */
    public static function user() {
        self::startSession();
        
        if (!self::check()) {
            return null;
        }
        
        $name = $_SESSION['user_name'] ?? null;
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'name' => $name,
            'full_name' => $name,
            'status' => $_SESSION['user_status'] ?? 'active'
        ];
    }
    
    /**
     * Require authentication (redirect if not logged in)
     */
    public static function require() {
        if (!self::check()) {
            if (self::isApiRequest()) {
                Response::unauthorized('Authentication required');
            } else {
                header('Location: /admin/login.php');
                exit;
            }
        }
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCsrfToken() {
        self::startSession();
        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public static function verifyCsrfToken($token) {
        self::startSession();
        
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Get CSRF token
     */
    public static function getCsrfToken() {
        self::startSession();
        return $_SESSION['csrf_token'] ?? self::generateCsrfToken();
    }
    
    /**
     * Check if request is an API request
     */
    private static function isApiRequest() {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        return strpos($requestUri, '/api/') !== false || 
               strpos($contentType, 'application/json') !== false;
    }
    
    /**
     * Check user status
     */
    public static function isActive() {
        self::startSession();
        return isset($_SESSION['user_status']) && $_SESSION['user_status'] === 'active';
    }
    
    /**
     * Update session data
     */
    public static function updateSession($key, $value) {
        self::startSession();
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session data
     */
    public static function getSession($key, $default = null) {
        self::startSession();
        return $_SESSION[$key] ?? $default;
    }
}
