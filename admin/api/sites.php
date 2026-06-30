<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

// 检查登录状态
if (!isLoggedIn()) {
    jsonResponse(false, null, '请先登录');
}

$db = getDB();

// 处理不同的 HTTP 方法
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGet($db);
            break;
        case 'POST':
            handlePost($db);
            break;
        case 'PUT':
            handlePut($db);
            break;
        case 'DELETE':
            handleDelete($db);
            break;
        default:
            jsonResponse(false, null, '不支持的请求方法');
    }
} catch (Exception $e) {
    jsonResponse(false, null, '服务器错误: ' . $e->getMessage());
}

/**
 * 获取网址列表或单个网址
 */
function handleGet($db) {
    // 获取单个网址
    if (isset($_GET['id'])) {
        $stmt = $db->prepare("SELECT * FROM sites WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $site = $stmt->fetch();
        
        if ($site) {
            jsonResponse(true, $site);
        } else {
            jsonResponse(false, null, '网址不存在');
        }
        return;
    }

    // 获取网址列表
    $sql = "SELECT s.*, g.name as group_name FROM sites s LEFT JOIN groups g ON s.group_id = g.id WHERE 1=1";
    $params = [];

    // 按分组筛选
    if (isset($_GET['group_id']) && $_GET['group_id'] !== '') {
        $sql .= " AND s.group_id = ?";
        $params[] = $_GET['group_id'];
    }

    // 搜索
    if (isset($_GET['search']) && trim($_GET['search']) !== '') {
        $sql .= " AND s.title LIKE ?";
        $params[] = '%' . $_GET['search'] . '%';
    }

    $sql .= " ORDER BY s.sort_order, s.id DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $sites = $stmt->fetchAll();

    jsonResponse(true, $sites);
}

/**
 * 添加网址或批量更新排序
 */
function handlePost($db) {
    $input = json_decode(file_get_contents('php://input'), true);

    // 批量更新排序
    if (isset($input['action']) && $input['action'] === 'batch_update_order') {
        if (!isset($input['updates']) || !is_array($input['updates'])) {
            jsonResponse(false, null, '无效的更新数据');
        }

        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE sites SET sort_order = ?, updated_at = datetime('now') WHERE id = ?");
            
            foreach ($input['updates'] as $update) {
                $stmt->execute([$update['sort_order'], $update['id']]);
            }
            
            $db->commit();
            jsonResponse(true, null, '排序更新成功');
        } catch (Exception $e) {
            $db->rollBack();
            jsonResponse(false, null, '排序更新失败: ' . $e->getMessage());
        }
        return;
    }

    // 验证必填字段
    if (!validateRequired(['title', 'url', 'group_id'], $input)) {
        jsonResponse(false, null, '请填写所有必填字段');
    }

    $stmt = $db->prepare("
        INSERT INTO sites (group_id, title, url, description, icon, is_featured, sort_order, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
    ");

    $result = $stmt->execute([
        $input['group_id'],
        $input['title'],
        $input['url'],
        $input['description'] ?? '',
        $input['icon'] ?? '',
        isset($input['is_featured']) ? 1 : 0,
        $input['sort_order'] ?? 0
    ]);

    if ($result) {
        jsonResponse(true, ['id' => $db->lastInsertId()], '添加成功');
    } else {
        jsonResponse(false, null, '添加失败');
    }
}

/**
 * 更新网址
 */
function handlePut($db) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id'])) {
        jsonResponse(false, null, '缺少网址ID');
    }

    // 验证必填字段
    if (!validateRequired(['title', 'url', 'group_id'], $input)) {
        jsonResponse(false, null, '请填写所有必填字段');
    }

    $stmt = $db->prepare("
        UPDATE sites 
        SET group_id = ?, title = ?, url = ?, description = ?, icon = ?, 
            is_featured = ?, sort_order = ?, updated_at = datetime('now')
        WHERE id = ?
    ");

    $result = $stmt->execute([
        $input['group_id'],
        $input['title'],
        $input['url'],
        $input['description'] ?? '',
        $input['icon'] ?? '',
        isset($input['is_featured']) ? 1 : 0,
        $input['sort_order'] ?? 0,
        $input['id']
    ]);

    if ($result) {
        jsonResponse(true, null, '更新成功');
    } else {
        jsonResponse(false, null, '更新失败');
    }
}

/**
 * 删除网址
 */
function handleDelete($db) {
    if (!isset($_GET['id'])) {
        jsonResponse(false, null, '缺少网址ID');
    }

    $stmt = $db->prepare("DELETE FROM sites WHERE id = ?");
    $result = $stmt->execute([$_GET['id']]);

    if ($result) {
        jsonResponse(true, null, '删除成功');
    } else {
        jsonResponse(false, null, '删除失败');
    }
}
