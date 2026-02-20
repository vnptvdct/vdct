<?php
/** @var array $report */
/** @var array $items */
$total = 0;
foreach ($items as $item) {
    $total += (float) $item['quantity'] * (float) $item['unit_price'];
}
$dt = new DateTime($report['report_date']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Bản in 01/TNDN #<?= (int) $report['id'] ?></title>
    <link rel="stylesheet" href="assets/print-01.css">
</head>
<body>
<div class="print-actions no-print">
    <a href="history.php?type=form_01_tndn">← Tra cứu</a>
    <button onclick="window.print()">In biểu mẫu</button>
</div>

<div class="page">
    <div class="header-top">
        <div class="header-right-box">
            <div>Mẫu số: 01/TNDN</div>
            <div class="small"><em>(Ban hành kèm theo Thông tư số<br>78/2014/TT-BTC của Bộ Tài chính)</em></div>
        </div>
    </div>

    <h1>BẢNG KÊ THU MUA HÀNG HÓA, DỊCH VỤ<br>MUA VÀO KHÔNG CÓ HÓA ĐƠN</h1>
    <p class="date-line"><em>(Ngày <?= $dt->format('d') ?> tháng <?= $dt->format('m') ?> năm <?= $dt->format('Y') ?>)</em></p>

    <div class="tax-wrap">
        <p class="tax-box"><strong>Mã số thuế: <?= e($report['tax_code']) ?></strong></p>
    </div>

    <p>- Tên doanh nghiệp: <strong><?= e($report['company_name']) ?></strong></p>
    <p>- Địa chỉ: <strong><?= e($report['company_address']) ?></strong></p>
    <p>- Địa chỉ nơi tổ chức thu mua: <?= e($report['purchase_location']) ?></p>
    <p>- Người phụ trách thu mua: <?= e($report['buyer_manager']) ?></p>

    <table class="report-table">
        <colgroup>
            <col style="width: 12%">
            <col style="width: 11%">
            <col style="width: 16%">
            <col style="width: 14%">
            <col style="width: 9%">
            <col style="width: 5.5%">
            <col style="width: 12%">
            <col style="width: 12%">
            <col style="width: 8.5%">
        </colgroup>
        <thead>
        <tr>
            <th rowspan="2">Ngày<br>tháng<br>năm<br>mua<br>hàng</th>
            <th colspan="3">Người bán</th>
            <th colspan="4">Hàng hóa mua vào</th>
            <th rowspan="2">Ghi chú</th>
        </tr>
        <tr>
            <th>Tên người bán</th>
            <th>Địa chỉ</th>
            <th>Số CMT<br>nhân dân</th>
            <th>Tên mặt hàng</th>
            <th>SL</th>
            <th>Đơn giá</th>
            <th>Tổng giá<br>thanh toán</th>
        </tr>
        <tr class="col-index">
            <td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td><td>7</td><td>8</td><td>9</td>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): $lineTotal = (float) $item['quantity'] * (float) $item['unit_price']; ?>
            <tr>
                <td><?= e((new DateTime($item['item_date']))->format('d/m/Y')) ?></td>
                <td><?= e($item['seller_name']) ?></td>
                <td><?= e($item['seller_address']) ?></td>
                <td><?= e($item['seller_id_no']) ?></td>
                <td><?= e($item['item_name']) ?></td>
                <td><?= number_format((float) $item['quantity'], 0, ',', '.') ?></td>
                <td><?= number_format((float) $item['unit_price'], 0, ',', '.') ?></td>
                <td><?= number_format($lineTotal, 0, ',', '.') ?></td>
                <td><?= e((string) $item['note']) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="7" class="left"><strong>Cộng:</strong></td>
            <td><strong><?= number_format($total, 0, ',', '.') ?></strong></td>
            <td></td>
        </tr>
        </tbody>
    </table>

    <p>- Tổng giá trị hàng hóa mua vào: <?= e(vn_money_words((int) $total)) ?>.</p>

    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-role">Người lập bảng kê</div>
                <div class="sign-note">(Ký, ghi rõ họ tên)</div>
            </td>
            <td>
                <div class="sign-role">Q. GIÁM ĐỐC</div>
            </td>
        </tr>
        <tr>
            <td class="sign-space"></td>
            <td class="sign-space"></td>
        </tr>
        <tr>
            <td><strong><?= e($report['buyer_manager']) ?></strong></td>
            <td><strong><?= e($report['director_name']) ?></strong></td>
        </tr>
    </table>
</div>
</body>
</html>
