<?php /** @var array $definition */ ?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><title><?= e($definition['name']) ?></title><link rel="stylesheet" href="assets/app.css"></head>
<body><div class="container">
<a href="index.php" class="back-link">← Về trang chủ</a>
<h1><?= e($definition['name']) ?> (<?= e($definition['code']) ?>)</h1>
<form action="submit.php?type=form_phieu_chi" method="post" class="panel">
<div class="grid-2"><label>Ngày phiếu<input type="date" name="voucher_date" required></label><label>Số phiếu<input type="text" name="voucher_no"></label></div>
<label>Đơn vị<input type="text" name="unit_name" value="VIỄN THÔNG QUẢNG NINH" required></label>
<label>Bộ phận<input type="text" name="department_name" required></label>
<label>Người nhận tiền<input type="text" name="receiver_name" required></label>
<label>Địa chỉ<input type="text" name="receiver_address" required></label>
<label>Lý do chi<input type="text" name="reason" required></label>
<div class="grid-2"><label>Số tiền<input type="number" step="0.01" name="amount" required></label><label>Bằng chữ<input type="text" name="amount_text" required></label></div>
<label>Kèm theo<input type="text" name="attached_docs" value="........................................"></label>
<div class="grid-2"><label>Giám đốc<input type="text" name="director_name" required></label><label>Kế toán trưởng<input type="text" name="chief_accountant_name" required></label></div>
<div class="grid-2"><label>Thủ quỹ<input type="text" name="cashier_name" required></label><label>Người lập phiếu<input type="text" name="creator_name" required></label></div>
<label>Người nhận tiền (ký)<input type="text" name="receiver_sign_name" required></label>
<button type="submit">Lưu và in</button>
</form></div></body></html>
