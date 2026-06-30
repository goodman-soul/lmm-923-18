<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// 检查登录状态
requireLogin();

$db = getDB();

// 获取统计数据
$totalSites = $db->query("SELECT COUNT(*) as count FROM sites")->fetch()['count'];
$totalGroups = $db->query("SELECT COUNT(*) as count FROM groups")->fetch()['count'];
$featuredSites = $db->query("SELECT COUNT(*) as count FROM sites WHERE is_featured = 1")->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - <?php echo SITE_NAME; ?></title>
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
                <a href="index.php" class="nav-item active">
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
                <a href="settings.php" class="nav-item">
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
                <h2>仪表盘</h2>
                <p>系统概览</p>
            </div>

            <div class="content-body">
                <!-- 统计卡片 -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">🔗</div>
                        <div class="stat-info">
                            <h3><?php echo $totalSites; ?></h3>
                            <p>总网址数</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📁</div>
                        <div class="stat-info">
                            <h3><?php echo $totalGroups; ?></h3>
                            <p>分组数量</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⭐</div>
                        <div class="stat-info">
                            <h3><?php echo $featuredSites; ?></h3>
                            <p>推荐网址</p>
                        </div>
                    </div>
                </div>

                <!-- 最近添加的网址 -->
                <div class="section">
                    <h3 class="section-title">最近添加</h3>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="col-title">标题</th>
                                    <th class="hide-mobile">网址</th>
                                    <th class="hide-mobile-full">分组</th>
                                    <th class="hide-mobile">添加时间</th>
                                    <th class="col-action">操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentStmt = $db->query("
                                    SELECT s.*, g.name as group_name 
                                    FROM sites s 
                                    LEFT JOIN groups g ON s.group_id = g.id 
                                    ORDER BY s.created_at DESC 
                                    LIMIT 10
                                ");
                                $recentSites = $recentStmt->fetchAll();
                                foreach ($recentSites as $site):
                                ?>
                                <tr>
                                    <td class="col-title">
                                        <div class="title-text"><?php echo htmlspecialchars($site['title']); ?></div>
                                        <div class="group-tag show-mobile"><span class="badge"><?php echo htmlspecialchars($site['group_name']); ?></span></div>
                                    </td>
                                    <td class="hide-mobile"><a href="<?php echo htmlspecialchars($site['url']); ?>" target="_blank" class="url-link"><?php echo htmlspecialchars($site['url']); ?></a></td>
                                    <td class="hide-mobile-full"><span class="badge"><?php echo htmlspecialchars($site['group_name']); ?></span></td>
                                    <td class="hide-mobile"><?php echo date('Y-m-d H:i', strtotime($site['created_at'])); ?></td>
                                    <td class="col-action">
                                        <a href="sites.php?edit=<?php echo $site['id']; ?>" class="btn-action btn-edit">编辑</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // 移动端菜单切换
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
</body>
</html>
