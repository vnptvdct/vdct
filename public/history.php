<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/helpers.php';
$forms = require __DIR__ . '/../app/Forms/registry.php';
$type = $_GET['type'] ?? '';
$q = trim($_GET['q'] ?? '');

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

$rows = [];
$columns = [];
if ($type === 'form_01_tndn') {
    $rows = form01_search($q !== '' ? $q : null);
    $columns = ['id','report_date','tax_code','company_name','buyer_manager','created_at'];
} elseif ($type === 'form_bang_ke_chi') {
    $rows = bangke_search($q !== '' ? $q : null);
    $columns = ['id','request_date','employee_name','receiver_name','created_at'];
} elseif ($type === 'form_phieu_chi') {
    $rows = phieuchi_search($q !== '' ? $q : null);
    $columns = ['id','voucher_date','voucher_no','receiver_name','reason','created_at'];
} else {
    http_response_code(400);
    exit('Biểu mẫu chưa có tra cứu.');
}
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Tra cứu <?= e($forms[$type]['code']) ?></title><link rel="stylesheet" href="assets/app.css"></head>
<body><div class="container">
<a href="index.php" class="back-link">← Về trang chủ</a>
<h1>Tra cứu / in lại - <?= e($forms[$type]['name']) ?></h1>
<form method="get" class="panel search-form"><input type="hidden" name="type" value="<?= e($type) ?>"><input type="text" name="q" value="<?= e($q) ?>" placeholder="Từ khóa"><button type="submit">Tìm</button></form>
<table><thead><tr><?php foreach ($columns as $c): ?><th><?= e($c) ?></th><?php endforeach; ?><th></th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="<?= count($columns)+1 ?>">Chưa có dữ liệu.</td></tr><?php endif; ?>
<?php foreach ($rows as $row): ?><tr><?php foreach($columns as $c): ?><td><?= e((string)($row[$c] ?? '')) ?></td><?php endforeach; ?><td><a href="print.php?type=<?= e($type) ?>&id=<?= (int) $row['id'] ?>" target="_blank">In lại</a></td></tr><?php endforeach; ?>
</tbody></table>
</div></body></html>
