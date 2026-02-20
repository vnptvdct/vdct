<?php
/** @var array $report */
/** @var array $items */
$total = 0;
foreach ($items as $item) { $total += (float) $item['total_amount']; }
$dt = new DateTime($report['request_date']);
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><title>Bảng kê đề nghị thanh toán</title><link rel="stylesheet" href="assets/print-bangke-chi.css"></head>
<body>
<div class="print-actions no-print"><a href="history.php?type=form_bang_ke_chi">← Tra cứu</a><button onclick="window.print()">In biểu mẫu</button></div>
<div class="page">
<div class="top"><div><strong>ĐƠN VỊ: <?= e($report['unit_name']) ?></strong><br><strong>BỘ PHẬN: <?= e($report['department_name']) ?></strong></div><div><strong>Mẫu 06-TT</strong></div></div>
<h1>BẢNG KÊ ĐỀ NGHỊ THANH TOÁN</h1>
<p class="center">Ngày <?= $dt->format('d') ?> tháng <?= $dt->format('m') ?> năm <?= $dt->format('Y') ?></p>
<p class="center"><strong>Kính gửi: <?= e($report['receiver_name']) ?></strong></p>
<p>Họ và tên: <?= e($report['employee_name']) ?></p>
<p>Bộ phận công tác: <?= e($report['employee_department']) ?></p>
<p>Đề nghị thanh toán các khoản chi sau:</p>
<table class="report-table"><thead><tr><th>TT</th><th>Ký hiệu</th><th>Số</th><th>Ngày tháng</th><th>Mã số thuế</th><th>Nội dung chi</th><th>Tiền chưa thuế</th><th>Thuế VAT 8%</th><th>Tổng tiền thanh toán</th></tr></thead>
<tbody><?php foreach($items as $idx=>$item): ?><tr><td><?= $idx+1 ?></td><td><?= e($item['doc_symbol']) ?></td><td><?= e($item['doc_number']) ?></td><td><?= e((string)$item['doc_date']) ?></td><td><?= e($item['tax_code']) ?></td><td class="left"><?= e($item['content']) ?></td><td><?= number_format((float)$item['pre_tax_amount'],0,',','.') ?></td><td><?= number_format((float)$item['vat_amount'],0,',','.') ?></td><td><?= number_format((float)$item['total_amount'],0,',','.') ?></td></tr><?php endforeach; ?>
<tr><td colspan="6"><strong>Tổng</strong></td><td><strong><?= number_format(array_sum(array_map(fn($r)=>(float)$r['pre_tax_amount'],$items)),0,',','.') ?></strong></td><td><strong><?= number_format(array_sum(array_map(fn($r)=>(float)$r['vat_amount'],$items)),0,',','.') ?></strong></td><td><strong><?= number_format($total,0,',','.') ?></strong></td></tr>
</tbody></table>
<p>Thanh toán: ............................................. <strong><?= number_format($total,0,',','.') ?> đồng</strong></p>
<p>Bằng chữ: <em><?= e($report['amount_text']) ?></em></p>
<table class="sign"><tr><td><strong>Người lập biểu</strong></td><td><strong>Lãnh đạo đơn vị</strong></td></tr><tr><td class="space"></td><td class="space"></td></tr><tr><td><strong><?= e($report['signer_left']) ?></strong></td><td><strong><?= e($report['signer_right']) ?></strong></td></tr></table>
</div></body></html>
