<?php
/**
 * Authentication Controller
 * Handles JSON API requests for login, logout, registration, password reset, and account management.
 * Each method sets Content-Type: application/json and returns JSON. Called from App routes.
 */

class AuthController
{
    /** POST: Create a verification token and (if mail works) send email. Returns { success, message, verify_url? }. */
    public static function requestVerification()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        if (empty($name) || empty($email) || empty($phone)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Name, email and phone are required']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        $result = Auth::requestEmailVerification($name, $email, $phone);
        if (!$result['success']) {
            http_response_code(400);
        } else {
            http_response_code(201);
        }
        echo json_encode($result);
        exit;
    }

    /** POST: Register with name, email, phone, password. Legacy path; email verification flow is preferred. */
    public static function register()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';
        if (empty($name) || empty($email) || empty($phone) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            exit;
        }
        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }
        $result = Auth::register($name, $email, $phone, $password);
        if ($result['success']) {
            Auth::login($email, $password);
            http_response_code(201);
        } else {
            http_response_code(400);
        }
        echo json_encode($result);
        exit;
    }
    
    /**
     * Handle login
     */
    public static function login()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        
        // Validation
        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email and password are required']);
            exit;
        }
        
        $result = Auth::login($email, $password);
        
        if (!$result['success']) {
            http_response_code(401);
        }
        
        echo json_encode($result);
        exit;
    }
    
    /**
     * Handle logout
     */
    public static function logout()
    {
        header('Content-Type: application/json');
        
        $result = Auth::logout();
        echo json_encode($result);
        exit;
    }
    
    /**
     * Handle account deletion
     */
    public static function deleteAccount()
    {
        header('Content-Type: application/json');
        
        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $result = Auth::deleteAccount($userId);
        
        if (!$result['success']) {
            http_response_code(400);
        }
        
        echo json_encode($result);
        exit;
    }
    
    /**
     * Change password for logged-in user
     */
    public static function changePassword()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $currentPassword = $data['current_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'New passwords do not match']);
            exit;
        }

        if (strlen($newPassword) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }

        if ($currentPassword === $newPassword) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => t('change_password_same_as_current')]);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $result = Auth::changePassword($userId, $currentPassword, $newPassword);

        if (!$result['success']) {
            http_response_code(400);
        }

        echo json_encode($result);
        exit;
    }
    
    /**
     * Get current user info
     */
    public static function getCurrentUser()
    {
        header('Content-Type: application/json');
        
        $user = Auth::getCurrentUser();
        if ($user) {
            echo json_encode(['success' => true, 'user' => $user]);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        }
        exit;
    }
    
    /**
     * Show verify-email page (set password after clicking link)
     */
    public static function verifyEmailPage()
    {
        $token = trim($_GET['token'] ?? '');
        $pending = Auth::getPendingRegistrationByToken($token);
        if (!$pending) {
            $_GET['error'] = 'invalid_token';
        }
        extract(['token' => $token, 'pending' => $pending]);
        require_once VIEWS_PATH . '/verify-email.php';
        exit;
    }

    /**
     * Complete verification: set website password (POST)
     */
    public static function verifyEmailComplete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(baseUrl('register'));
        }
        $token = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if ($password !== $confirm) {
            redirect(baseUrl('verify-email') . '?token=' . urlencode($token) . '&error=mismatch');
        }
        $result = Auth::completeRegistrationWithToken($token, $password);
        if ($result['success']) {
            redirect(baseUrl('/?registered=1'));
        }
        redirect(baseUrl('verify-email') . '?token=' . urlencode($token) . '&error=invalid');
    }

    /**
     * Handle password reset request
     */
    public static function requestPasswordReset()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $email = trim($data['email'] ?? '');
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Valid email is required']);
            exit;
        }
        
        $result = Auth::requestPasswordReset($email);
        
        if (!$result['success']) {
            http_response_code(400);
        }
        
        echo json_encode($result);
        exit;
    }
    
    /**
     * Handle password reset with token
     */
    public static function resetPassword()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $token = $data['token'] ?? '';
        $password = $data['password'] ?? '';
        
        if (empty($token) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Token and password are required']);
            exit;
        }
        
        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }
        
        $result = Auth::resetPassword($token, $password);
        
        if (!$result['success']) {
            http_response_code(400);
        }
        
        echo json_encode($result);
        exit;
    }
}
