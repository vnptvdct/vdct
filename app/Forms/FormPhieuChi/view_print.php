<?php /** @var array $report */ $dt = new DateTime($report['voucher_date']); ?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><title>Phiếu chi</title><link rel="stylesheet" href="assets/print-phieu-chi.css"></head>
<body>
<div class="print-actions no-print"><a href="history.php?type=form_phieu_chi">← Tra cứu</a><button onclick="window.print()">In biểu mẫu</button></div>
<div class="page">
<table class="head"><tr><td><strong><?= e($report['unit_name']) ?></strong><br><strong>Đơn vị: <?= e($report['department_name']) ?></strong></td><td class="right"><strong>Mẫu số 02 - TT</strong><br>(Ban hành theo QĐ 15/2006/QĐ-BTC)</td></tr></table>
<p class="right">Số phiếu: <?= e($report['voucher_no']) ?></p>
<h1>PHIẾU CHI</h1>
<p class="center">Ngày <?= $dt->format('d') ?> tháng <?= $dt->format('m') ?> năm <?= $dt->format('Y') ?></p>
<p>Họ và tên người nhận tiền: <?= e($report['receiver_name']) ?></p>
<p>Địa chỉ: <?= e($report['receiver_address']) ?></p>
<p>Lý do chi: <?= e($report['reason']) ?></p>
<p>Số tiền: <?= number_format((float)$report['amount'],0,',','.') ?> đồng (Viết bằng chữ): <?= e($report['amount_text']) ?></p>
<p>Kèm theo: <?= e($report['attached_docs']) ?> Chứng từ gốc: .....................................</p>
<table class="sign"><tr><td><strong>Giám đốc</strong><br>(Ký, họ tên, đóng dấu)</td><td><strong>Kế toán trưởng</strong><br>(Ký, họ tên)</td><td><strong>Thủ quỹ</strong><br>(Ký, họ tên)</td><td><strong>Người lập phiếu</strong><br>(Ký, họ tên)</td><td><strong>Người nhận tiền</strong><br>(Ký, họ tên)</td></tr>
<tr><td class="space"></td><td class="space"></td><td class="space"></td><td class="space"></td><td class="space"></td></tr>
<tr><td><strong><?= e($report['director_name']) ?></strong></td><td><strong><?= e($report['chief_accountant_name']) ?></strong></td><td><strong><?= e($report['cashier_name']) ?></strong></td><td><strong><?= e($report['creator_name']) ?></strong></td><td><strong><?= e($report['receiver_sign_name']) ?></strong></td></tr></table>
<p>Đã nhận đủ số tiền bằng chữ: <?= e($report['amount_text']) ?></p>
</div></body></html>
