<?php
/**
 * 认证管理配置
 */

// 启用 session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 默认管理员账户配置（可在数据库中修改）
define('DEFAULT_ADMIN_USERNAME', 'admin');
define('DEFAULT_ADMIN_PASSWORD', 'admin123');

/**
 * 检查用户是否已登录
 */
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * 要求用户登录
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getAdminPath('login.php'));
        exit;
    }
}

/**
 * 用户登录
 */
function login($username, $password) {
    $db = getDB();
    
    // 先检查数据库中是否有管理员账户
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // 验证数据库密码
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_id'] = $admin['id'];
            return true;
        }
    } else {
        // 如果数据库没有账户，使用默认账户
        if ($username === DEFAULT_ADMIN_USERNAME && $password === DEFAULT_ADMIN_PASSWORD) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_id'] = 0;
            return true;
        }
    }
    
    return false;
}

/**
 * 用户登出
 */
function logout() {
    session_destroy();
    header('Location: ' . getAdminPath('login.php'));
    exit;
}

/**
 * 获取当前登录用户名
 */
function getCurrentUsername() {
    return $_SESSION['admin_username'] ?? '';
}

/**
 * 获取管理后台路径
 */
function getAdminPath($path = '') {
    $basePath = '/admin';
    if ($path) {
        return $basePath . '/' . ltrim($path, '/');
    }
    return $basePath;
}

/**
 * 修改密码
 */
function changePassword($oldPassword, $newPassword) {
    $db = getDB();
    $username = getCurrentUsername();
    
    // 先验证旧密码
    if (!login($username, $oldPassword)) {
        return false;
    }
    
    // 检查是否已有数据库记录
    $stmt = $db->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    if ($admin) {
        // 更新现有记录
        $stmt = $db->prepare("UPDATE admins SET password = ?, updated_at = datetime('now') WHERE username = ?");
        return $stmt->execute([$hashedPassword, $username]);
    } else {
        // 插入新记录
        $stmt = $db->prepare("INSERT INTO admins (username, password, created_at, updated_at) VALUES (?, ?, datetime('now'), datetime('now'))");
        return $stmt->execute([$username, $hashedPassword]);
    }
}
