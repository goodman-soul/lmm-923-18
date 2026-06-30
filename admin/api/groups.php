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
 * 获取分组列表或单个分组
 */
function handleGet($db) {
    // 获取单个分组
    if (isset($_GET['id'])) {
        $stmt = $db->prepare("SELECT * FROM groups WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $group = $stmt->fetch();
        
        if ($group) {
            jsonResponse(true, $group);
        } else {
            jsonResponse(false, null, '分组不存在');
        }
        return;
    }

    // 获取分组列表（包含网址数量）
    $sql = "
        SELECT g.*, COUNT(s.id) as site_count 
        FROM groups g 
        LEFT JOIN sites s ON g.id = s.group_id 
        GROUP BY g.id 
        ORDER BY g.sort_order, g.id
    ";

    $stmt = $db->query($sql);
    $groups = $stmt->fetchAll();

    jsonResponse(true, $groups);
}

/**
 * 添加分组或批量更新排序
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
            $stmt = $db->prepare("UPDATE groups SET sort_order = ?, updated_at = datetime('now') WHERE id = ?");
            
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
    if (!validateRequired(['name'], $input)) {
        jsonResponse(false, null, '请填写分组名称');
    }

    $stmt = $db->prepare("
        INSERT INTO groups (name, sort_order, created_at, updated_at)
        VALUES (?, ?, datetime('now'), datetime('now'))
    ");

    $result = $stmt->execute([
        $input['name'],
        $input['sort_order'] ?? 0
    ]);

    if ($result) {
        jsonResponse(true, ['id' => $db->lastInsertId()], '添加成功');
    } else {
        jsonResponse(false, null, '添加失败');
    }
}

/**
 * 更新分组
 */
function handlePut($db) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id'])) {
        jsonResponse(false, null, '缺少分组ID');
    }

    // 验证必填字段
    if (!validateRequired(['name'], $input)) {
        jsonResponse(false, null, '请填写分组名称');
    }

    $stmt = $db->prepare("
        UPDATE groups 
        SET name = ?, sort_order = ?, updated_at = datetime('now')
        WHERE id = ?
    ");

    $result = $stmt->execute([
        $input['name'],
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
 * 删除分组
 */
function handleDelete($db) {
    if (!isset($_GET['id'])) {
        jsonResponse(false, null, '缺少分组ID');
    }

    // 检查分组下是否有网址
    $checkStmt = $db->prepare("SELECT COUNT(*) as count FROM sites WHERE group_id = ?");
    $checkStmt->execute([$_GET['id']]);
    $count = $checkStmt->fetch()['count'];

    if ($count > 0) {
        jsonResponse(false, null, "该分组下有 {$count} 个网址，删除分组将同时删除这些网址");
    }

    $stmt = $db->prepare("DELETE FROM groups WHERE id = ?");
    $result = $stmt->execute([$_GET['id']]);

    if ($result) {
        jsonResponse(true, null, '删除成功');
    } else {
        jsonResponse(false, null, '删除失败');
    }
}
