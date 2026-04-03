<?php
/* =============================================
   RK Interiors - Authentication Functions
   ============================================= */

// Include database configuration
require_once dirname(__DIR__) . '/config/db.php';

session_start();

function isLoggedIn() {
    return isset($_SESSION['rk_admin']) && $_SESSION['rk_admin'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function login($username, $password) {
    if ($username === ADMIN_USER && $password === ADMIN_PASS) {
        $_SESSION['rk_admin'] = true;
        $_SESSION['rk_user'] = $username;
        $_SESSION['login_time'] = time();
        
        // Log login attempt
        logAdminAction('login', 'Successful login from ' . $_SERVER['REMOTE_ADDR']);
        
        return true;
    }
    
    // Log failed attempt
    logAdminAction('login_failed', "Failed login attempt for username: $username");
    
    return false;
}

function logout() {
    logAdminAction('logout', 'User logged out');
    session_destroy();
}

function logAdminAction($action, $details = '') {
    try {
        // Check if Database class exists
        if (class_exists('Database')) {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("INSERT INTO admin_logs (admin_user, action, details, ip_address) VALUES (?, ?, ?, ?)");
            $user = $_SESSION['rk_user'] ?? 'guest';
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $stmt->bind_param('ssss', $user, $action, $details, $ip);
            $stmt->execute();
        }
    } catch (Exception $e) {
        // Silent fail - don't break the application for logging errors
        error_log("Admin log error: " . $e->getMessage());
    }
}
?>