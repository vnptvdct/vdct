<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/helpers.php';
$forms = require __DIR__ . '/../app/Forms/registry.php';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Trang chủ biểu mẫu</title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<body>
<div class="container">
    <h1>Hệ thống nhập liệu & in biểu mẫu</h1>
    <p>Chọn loại biểu mẫu để nhập mới hoặc tra cứu in lại.</p>

    <div class="cards">
        <?php foreach ($forms as $key => $form): ?>
            <div class="card">
                <h2><?= e($form['code']) ?></h2>
                <p><?= e($form['name']) ?></p>
                <div class="actions">
                    <a class="btn" href="form.php?type=<?= e($key) ?>">Nhập mới</a>
                    <a class="btn secondary" href="history.php?type=<?= e($key) ?>">Tra cứu / In lại</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
