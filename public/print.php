<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/helpers.php';
$forms = require __DIR__ . '/../app/Forms/registry.php';
$type = $_GET['type'] ?? '';
$id = (int) ($_GET['id'] ?? 0);

if (!isset($forms[$type])) {
    http_response_code(404);
    exit('Không tìm thấy loại biểu mẫu.');
}

$moduleFile = $forms[$type]['module'] ?? '';
if ($moduleFile === '' || !is_file($moduleFile)) {
    http_response_code(500);
    exit('Thiếu file cấu hình module biểu mẫu: ' . $type);
}
$module = require $moduleFile;
$handlerFile = $module['handler'] ?? '';
if ($handlerFile === '' || !is_file($handlerFile)) {
    http_response_code(500);
    exit('Thiếu file xử lý của biểu mẫu: ' . $type);
}
require_once $handlerFile;

if ($type === 'form_01_tndn') {
    $data = form01_find($id);
    if (!$data) { http_response_code(404); exit('Không tìm thấy dữ liệu để in.'); }
    $report = $data['report'];
    $items = $data['items'];
} elseif ($type === 'form_bang_ke_chi') {
    $data = bangke_find($id);
    if (!$data) { http_response_code(404); exit('Không tìm thấy dữ liệu để in.'); }
    $report = $data['report'];
    $items = $data['items'];
} elseif ($type === 'form_phieu_chi') {
    $report = phieuchi_find($id);
    if (!$report) { http_response_code(404); exit('Không tìm thấy dữ liệu để in.'); }
} else {
    http_response_code(400);
    exit('Biểu mẫu chưa được cấu hình in.');
}

require $module['view_print'];
