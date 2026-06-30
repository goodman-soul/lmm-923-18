<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$db = getDB();

// 获取推荐网址
$featuredStmt = $db->prepare("SELECT * FROM sites WHERE is_featured = 1 ORDER BY sort_order LIMIT ?");
$featuredStmt->execute([FEATURED_LIMIT]);
$featuredSites = $featuredStmt->fetchAll();

// 获取所有分组和网址（用于"更多"面板）
$groupsStmt = $db->query("SELECT * FROM groups ORDER BY sort_order");
$groups = $groupsStmt->fetchAll();

$allSites = [];
foreach ($groups as $group) {
    $sitesStmt = $db->prepare("SELECT * FROM sites WHERE group_id = ? ORDER BY sort_order");
    $sitesStmt->execute([$group['id']]);
    $allSites[$group['id']] = $sitesStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_DESCRIPTION; ?></title>
    <link rel="stylesheet" href="static/css/main.css">
</head>
<body>
    <!-- 主容器 -->
    <div class="container">
        <!-- 顶部导航 -->
        <header class="header">
            <h1 class="logo"><?php echo SITE_NAME; ?></h1>
            <div class="header-actions">
                <button id="moreBtn" class="btn-more">更多</button>
                <a href="admin/" class="btn-admin">管理后台</a>
            </div>
        </header>

        <!-- 推荐网址卡片 -->
        <main class="main-content">
            <h2 class="section-title">推荐网址</h2>
            <div class="sites-grid">
                <?php foreach ($featuredSites as $site): ?>
                <a href="<?php echo htmlspecialchars($site['url']); ?>" 
                   target="_blank" 
                   class="site-card">
                    <div class="site-icon">
                        <?php if (!empty($site['icon'])): ?>
                            <img src="<?php echo htmlspecialchars($site['icon']); ?>" alt="">
                        <?php else: ?>
                            <span class="icon-placeholder"><?php echo mb_substr($site['title'], 0, 1); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="site-info">
                        <h3 class="site-title"><?php echo htmlspecialchars($site['title']); ?></h3>
                        <?php if (!empty($site['description'])): ?>
                            <p class="site-desc"><?php echo htmlspecialchars($site['description']); ?></p>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </main>

        <!-- 页脚 -->
        <footer class="footer">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. 轻量级网址导航系统</p>
        </footer>
    </div>

    <!-- 右侧滑入面板 -->
    <div id="sidePanel" class="side-panel">
        <div class="panel-overlay"></div>
        <div class="panel-content">
            <div class="panel-header">
                <h2>全部网址</h2>
                <button id="closePanel" class="btn-close">&times;</button>
            </div>
            <div class="panel-body">
                <!-- 分组筛选 -->
                <div class="group-tabs">
                    <button class="tab-btn active" data-group="all">全部</button>
                    <?php foreach ($groups as $group): ?>
                        <button class="tab-btn" data-group="<?php echo $group['id']; ?>">
                            <?php echo htmlspecialchars($group['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- 网址列表 -->
                <div class="sites-list">
                    <?php foreach ($groups as $group): ?>
                        <div class="group-section" data-group-id="<?php echo $group['id']; ?>">
                            <h3 class="group-title"><?php echo htmlspecialchars($group['name']); ?></h3>
                            <div class="group-sites">
                                <?php if (isset($allSites[$group['id']])): ?>
                                    <?php foreach ($allSites[$group['id']] as $site): ?>
                                        <a href="<?php echo htmlspecialchars($site['url']); ?>" 
                                           target="_blank" 
                                           class="site-item">
                                            <div class="site-item-icon">
                                                <?php if (!empty($site['icon'])): ?>
                                                    <img src="<?php echo htmlspecialchars($site['icon']); ?>" alt="">
                                                <?php else: ?>
                                                    <span><?php echo mb_substr($site['title'], 0, 1); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="site-item-info">
                                                <h4><?php echo htmlspecialchars($site['title']); ?></h4>
                                                <?php if (!empty($site['description'])): ?>
                                                    <p><?php echo htmlspecialchars($site['description']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="static/js/main.js"></script>
</body>
</html>
