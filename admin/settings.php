<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// 检查登录状态
requireLogin();

$db = getDB();
$message = '';
$messageType = '';

// 处理密码修改
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = $_POST['old_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
        $message = '请填写所有字段';
        $messageType = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $message = '两次输入的新密码不一致';
        $messageType = 'error';
    } elseif (strlen($newPassword) < 6) {
        $message = '新密码长度至少为6个字符';
        $messageType = 'error';
    } else {
        // 验证旧密码并更新新密码
        $username = getCurrentUsername();
        
        // 先验证旧密码
        if (!login($username, $oldPassword)) {
            $message = '原密码错误';
            $messageType = 'error';
        } else {
            // 重新登录以恢复session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            
            // 更新密码
            if (changePassword($oldPassword, $newPassword)) {
                $message = '密码修改成功！';
                $messageType = 'success';
            } else {
                $message = '密码修改失败，请稍后重试';
                $messageType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>修改密码 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../static/css/admin.css">
</head>
<body>
    <!-- 移动端菜单按钮 -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-container">
        <!-- 左侧导航 -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1><?php echo SITE_NAME; ?></h1>
                <p>管理后台</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">仪表盘</span>
                </a>
                <a href="sites.php" class="nav-item">
                    <span class="nav-icon">🔗</span>
                    <span class="nav-text">网址管理</span>
                </a>
                <a href="groups.php" class="nav-item">
                    <span class="nav-icon">📁</span>
                    <span class="nav-text">分组管理</span>
                </a>
                <a href="settings.php" class="nav-item active">
                    <span class="nav-icon">⚙️</span>
                    <span class="nav-text">修改密码</span>
                </a>
                <a href="../" class="nav-item">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">返回首页</span>
                </a>
                <a href="logout.php" class="nav-item">
                    <span class="nav-icon">🚪</span>
                    <span class="nav-text">退出登录</span>
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="main-content">
            <div class="content-header">
                <div>
                    <h2>修改密码</h2>
                    <p>当前登录用户：<?php echo htmlspecialchars(getCurrentUsername()); ?></p>
                </div>
            </div>

            <div class="content-body">
                <div class="section" style="max-width: 600px;">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>" style="margin-bottom: 24px; padding: 16px; border-radius: 8px; <?php echo $messageType === 'success' ? 'background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 'background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;'; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="old_password">原密码 *</label>
                            <input type="password" id="old_password" name="old_password" class="form-input" required autocomplete="current-password">
                        </div>

                        <div class="form-group">
                            <label for="new_password">新密码 *</label>
                            <input type="password" id="new_password" name="new_password" class="form-input" required autocomplete="new-password" minlength="6">
                            <small style="color: #6c757d; font-size: 0.85rem; display: block; margin-top: 4px;">密码长度至少6个字符</small>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">确认新密码 *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" required autocomplete="new-password" minlength="6">
                        </div>

                        <div style="margin-top: 32px;">
                            <button type="submit" class="btn btn-primary">保存修改</button>
                            <a href="index.php" class="btn btn-secondary" style="margin-left: 12px; text-decoration: none;">取消</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // 移动端菜单切换
        const menuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (menuBtn) {
            menuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                menuBtn.classList.toggle('active');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                menuBtn.classList.remove('active');
            });
        }
    </script>
</body>
</html>
