<?php
/**
 * Authentication Class
 * Handles login, logout, registration, password change, account deletion, and email verification.
 * Users are stored in data/users.json. Passwords are hashed with password_hash().
 */

class Auth
{
    private static $usersFile = null;
    
    /** Return the path to data/users.json; create the data directory if it doesn't exist. */
    private static function getUsersFile()
    {
        if (self::$usersFile === null) {
            $dataDir = BASE_PATH . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            self::$usersFile = $dataDir . '/users.json';
        }
        return self::$usersFile;
    }
    
    /** Load and decode users.json; return an array of user records or [] if file is missing. */
    private static function loadUsers()
    {
        $file = self::getUsersFile();
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        $users = json_decode($content, true);
        return $users ?: [];
    }
    
    /** Persist the users array to users.json as formatted JSON. */
    private static function saveUsers($users)
    {
        $file = self::getUsersFile();
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
    }
    
    /** Create a new user. Returns { success, message }; fails if email already exists. */
    public static function register($name, $email, $phone, $password)
    {
        $users = self::loadUsers();
        
        // Check if email already exists
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return ['success' => false, 'message' => 'Email already registered'];
            }
        }
        
        // Create new user
        $newUser = [
            'id' => uniqid('user_', true),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $users[] = $newUser;
        self::saveUsers($users);
        
        return ['success' => true, 'message' => 'Account created successfully', 'user' => $newUser];
    }
    
    /** Validate credentials and set session on success. Returns { success, message, user? }. */
    public static function login($email, $password)
    {
        $users = self::loadUsers();
        
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_phone'] = $user['phone'];
                    
                    return ['success' => true, 'message' => 'Login successful', 'user' => $user];
                } else {
                    return ['success' => false, 'message' => 'Invalid password'];
                }
            }
        }
        
        return ['success' => false, 'message' => 'Email not found'];
    }
    
    /** Clear session and log the user out. */
    public static function logout()
    {
        session_unset();
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    /** Return true if $_SESSION['user_id'] is set. */
    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }
    
    /** Return { id, name, email, phone } for the logged-in user, or null. */
    public static function getCurrentUser()
    {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'phone' => $_SESSION['user_phone']
        ];
    }
    
    /** Remove the user from users.json and log them out. Requires matching session user. */
    public static function deleteAccount($userId)
    {
        if (!self::isLoggedIn() || $_SESSION['user_id'] !== $userId) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        $users = self::loadUsers();
        $users = array_filter($users, function($user) use ($userId) {
            return $user['id'] !== $userId;
        });
        
        self::saveUsers(array_values($users));
        self::logout();
        
        return ['success' => true, 'message' => 'Account deleted successfully'];
    }
    
    /** Update the user's password. Verifies current password first. Returns { success, message }. */
    public static function changePassword($userId, $currentPassword, $newPassword)
    {
        if (!self::isLoggedIn() || $_SESSION['user_id'] !== $userId) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        $users = self::loadUsers();
        $found = false;

        foreach ($users as &$user) {
            if ($user['id'] === $userId) {
                $found = true;
                if (!password_verify($currentPassword, $user['password'])) {
                    return ['success' => false, 'message' => 'Current password is incorrect'];
                }
                $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                break;
            }
        }

        if (!$found) {
            return ['success' => false, 'message' => 'User not found'];
        }

        self::saveUsers($users);

        return ['success' => true, 'message' => 'Password updated successfully'];
    }
    
    /**
     * Request password reset
     */
    public static function requestPasswordReset($email)
    {
        $users = self::loadUsers();
        
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                // Generate reset token
                $token = bin2hex(random_bytes(32));
                $expires = time() + (60 * 60); // 1 hour
                
                // Save reset token
                $resetTokens = self::loadResetTokens();
                $resetTokens[$token] = [
                    'email' => $email,
                    'expires' => $expires,
                    'used' => false
                ];
                self::saveResetTokens($resetTokens);
                
                return ['success' => true, 'message' => 'Password reset link sent to your email', 'token' => $token];
            }
        }
        
        return ['success' => false, 'message' => 'Email not found'];
    }
    
    /**
     * Reset password with token
     */
    public static function resetPassword($token, $newPassword)
    {
        $resetTokens = self::loadResetTokens();
        
        if (!isset($resetTokens[$token])) {
            return ['success' => false, 'message' => 'Invalid or expired reset token'];
        }
        
        $resetData = $resetTokens[$token];
        
        if ($resetData['used'] || $resetData['expires'] < time()) {
            return ['success' => false, 'message' => 'Reset token has expired or been used'];
        }
        
        // Update password
        $users = self::loadUsers();
        foreach ($users as &$user) {
            if ($user['email'] === $resetData['email']) {
                $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                break;
            }
        }
        self::saveUsers($users);
        
        // Mark token as used
        $resetTokens[$token]['used'] = true;
        self::saveResetTokens($resetTokens);
        
        return ['success' => true, 'message' => 'Password reset successfully'];
    }
    
    /**
     * Load reset tokens
     */
    private static function loadResetTokens()
    {
        $file = BASE_PATH . '/data/reset_tokens.json';
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        $tokens = json_decode($content, true);
        return $tokens ?: [];
    }
    
    /**
     * Save reset tokens
     */
    private static function saveResetTokens($tokens)
    {
        $file = BASE_PATH . '/data/reset_tokens.json';
        file_put_contents($file, json_encode($tokens, JSON_PRETTY_PRINT));
    }

    /**
     * Get pending registrations file path
     */
    private static function getPendingFile()
    {
        $dataDir = BASE_PATH . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        return $dataDir . '/pending_registrations.json';
    }

    private static function loadPending()
    {
        $file = self::getPendingFile();
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }

    private static function savePending($data)
    {
        file_put_contents(self::getPendingFile(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Request email verification: create pending registration and send verification link.
     * Proves the user owns the email when they click the link.
     */
    public static function requestEmailVerification($name, $email, $phone)
    {
        $users = self::loadUsers();
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return ['success' => false, 'message' => 'Email already registered'];
            }
        }

        $token = bin2hex(random_bytes(32));
        $expires = time() + (60 * 60 * 24); // 24 hours

        $pending = self::loadPending();
        $pending[$token] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'expires' => $expires,
        ];
        self::savePending($pending);

        $verifyUrl = baseUrl('verify-email') . '?token=' . urlencode($token);
        if (function_exists('mail') && defined('APP_NAME')) {
            $subject = 'Verify your email - ' . APP_NAME;
            $body = "Hello,\n\nClick this link to verify your email and set your account password:\n" . $verifyUrl . "\n\nThis link expires in 24 hours.";
            @mail($email, $subject, $body, 'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        }

        return ['success' => true, 'message' => 'Verification link created', 'verify_url' => $verifyUrl];
    }

    /**
     * Get pending registration by token (for verify-email page)
     */
    public static function getPendingRegistrationByToken($token)
    {
        if (empty($token)) {
            return null;
        }
        $pending = self::loadPending();
        if (!isset($pending[$token])) {
            return null;
        }
        $data = $pending[$token];
        if (($data['expires'] ?? 0) < time()) {
            unset($pending[$token]);
            self::savePending($pending);
            return null;
        }
        return $data;
    }

    /**
     * Complete registration: create user from pending token and set website password
     */
    public static function completeRegistrationWithToken($token, $password)
    {
        $data = self::getPendingRegistrationByToken($token);
        if (!$data) {
            return ['success' => false, 'message' => 'Invalid or expired verification link'];
        }
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        $result = self::register($data['name'], $data['email'], $data['phone'], $password);
        if (!$result['success']) {
            return $result;
        }

        $pending = self::loadPending();
        unset($pending[$token]);
        self::savePending($pending);

        self::login($data['email'], $password);
        return ['success' => true, 'message' => 'Account created successfully', 'user' => $result['user']];
    }
}
