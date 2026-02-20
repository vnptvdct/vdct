<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/helpers.php';
$forms = require __DIR__ . '/../app/Forms/registry.php';
$type = $_GET['type'] ?? '';

if (!isset($forms[$type])) {
    http_response_code(404);
    exit('Không tìm thấy loại biểu mẫu.');
}

$definition = $forms[$type];
$moduleFile = $definition['module'] ?? '';
if ($moduleFile === '' || !is_file($moduleFile)) {
    http_response_code(500);
    exit('Thiếu file cấu hình module biểu mẫu: ' . e($type));
}

$module = require $moduleFile;
$viewForm = $module['view_form'] ?? '';
if ($viewForm === '' || !is_file($viewForm)) {
    http_response_code(500);
    exit('Thiếu file giao diện nhập liệu cho biểu mẫu: ' . e($type));
}

require $viewForm;
