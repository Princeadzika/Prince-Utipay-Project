<?php
/**
 * Authentication API Endpoint
 * Handles user login, logout, and session management
 */

header('Content-Type: application/json');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostOrigin = $scheme . '://' . $_SERVER['HTTP_HOST'];
$origin = (isset($_SERVER['HTTP_ORIGIN']) && stripos($_SERVER['HTTP_ORIGIN'], $_SERVER['HTTP_HOST']) !== false)
    ? $_SERVER['HTTP_ORIGIN']
    : $hostOrigin;
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Credentials: true');
header('Vary: Origin');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching for auth status endpoints
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Validator.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'login';

try {
    $userModel = new User();
    
    switch ($action) {
        case 'login':
            // User login
            if ($method !== 'POST') {
                Response::error('Method not allowed', null, 405);
            }
            
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);
            
            if (!$data) {
                Response::validationError(['request' => 'Invalid JSON data']);
            }
            
            $email = Validator::email($data['email'] ?? '');
            $password = $data['password'] ?? '';
            
            if (!$email || empty($password)) {
                Response::validationError([
                    'email' => !$email ? 'Invalid email address' : null,
                    'password' => empty($password) ? 'Password is required' : null
                ]);
            }
            
            $user = $userModel->verifyPassword($email, $password);
            
            if (!$user) {
                Response::error('Invalid email or password', null, 401);
            }
            
            if ($user['status'] !== 'active') {
                Response::error('Your account is not active. Please contact support.', null, 403);
            }
            
            // Login user
            Auth::login($user);
            
            Response::success('Login successful', [
                'user' => [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $user['full_name'],
                    'status' => $user['status']
                ],
                'csrf_token' => Auth::getCsrfToken()
            ]);
            break;
            
        case 'register':
            // User registration
            if ($method !== 'POST') {
                Response::error('Method not allowed', null, 405);
            }
            
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);
            
            if (!$data) {
                Response::validationError(['request' => 'Invalid JSON data']);
            }
            
            $email = Validator::email($data['email'] ?? '');
            $password = $data['password'] ?? '';
            $fullName = Validator::sanitizeString($data['full_name'] ?? '');
            $phone = Validator::phone($data['phone'] ?? '');
            $country = Validator::sanitizeString($data['country'] ?? '');
            
            $errors = [];
            
            if (!$email) {
                $errors['email'] = 'Invalid email address';
            } elseif ($userModel->emailExists($email)) {
                $errors['email'] = 'Email already exists';
            }
            
            if (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters';
            }
            
            if (empty($fullName)) {
                $errors['full_name'] = 'Full name is required';
            }
            
            if (!empty($errors)) {
                Response::validationError($errors);
            }
            
            $userId = $userModel->create($email, $password, $fullName, $phone, $country);
            
            if ($userId) {
                $user = $userModel->findById($userId);
                Auth::login($user);
                
                Response::created('Registration successful', [
                    'user' => [
                        'id' => $user['id'],
                        'email' => $user['email'],
                        'name' => $user['full_name']
                    ],
                    'csrf_token' => Auth::getCsrfToken()
                ]);
            } else {
                Response::error('Registration failed. Please try again.');
            }
            break;
            
        case 'logout':
            // User logout
            Auth::logout();
            Response::success('Logout successful');
            break;
            
        case 'check':
            // Check authentication status
            if (Auth::check()) {
                $user = Auth::user();
                Response::success('User is authenticated', [
                    'authenticated' => true,
                    'user' => $user,
                    'csrf_token' => Auth::getCsrfToken()
                ]);
            } else {
                Response::success('User is not authenticated', [
                    'authenticated' => false
                ]);
            }
            break;
            
        case 'csrf':
            // Get CSRF token
            $token = Auth::getCsrfToken();
            Response::success('CSRF token generated', ['csrf_token' => $token]);
            break;
            
        default:
            Response::validationError(['action' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Auth API error: " . $e->getMessage());
    Response::serverError('An error occurred during authentication');
}
