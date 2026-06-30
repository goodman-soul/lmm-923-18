<?php
/**
 * 全局配置文件
 */

// 网站信息
define('SITE_NAME', '极简导航');
define('SITE_DESCRIPTION', '轻量级网址导航系统');

// 首页展示推荐网址数量
define('FEATURED_LIMIT', 8);

// 时区设置
date_default_timezone_set('Asia/Shanghai');

// 启用错误报告（生产环境请关闭）
error_reporting(E_ALL);
ini_set('display_errors', 1);

// JSON 响应函数
function jsonResponse($success, $data = null, $message = '') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 验证必填字段
function validateRequired($fields, $data) {
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            return false;
        }
    }
    return true;
}
