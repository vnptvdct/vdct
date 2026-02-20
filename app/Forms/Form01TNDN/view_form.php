<?php
/** @var array $definition */
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?= e($definition['code']) ?> - <?= e($definition['name']) ?></title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<body>
<div class="container">
    <a href="index.php" class="back-link">← Về trang chủ</a>
    <h1><?= e($definition['name']) ?> (<?= e($definition['code']) ?>)</h1>

    <form action="submit.php?type=form_01_tndn" method="post" class="panel">
        <h2>Thông tin chung</h2>
        <div class="grid-2">
            <label>Ngày lập bảng kê<input type="date" name="report_date" required></label>
            <label>Mã số thuế<input type="text" name="tax_code" required></label>
        </div>
        <label>Tên doanh nghiệp<input type="text" name="company_name" value="Viễn thông Quảng Ninh" required></label>
        <label>Địa chỉ doanh nghiệp<input type="text" name="company_address" required></label>
        <label>Địa chỉ nơi tổ chức thu mua<input type="text" name="purchase_location" required></label>
        <div class="grid-2">
            <label>Người phụ trách thu mua<input type="text" name="buyer_manager" required></label>
            <label>Q. Giám đốc ký<input type="text" name="director_name" required></label>
        </div>

        <h2>Chi tiết thu mua</h2>
        <table id="items-table">
            <thead>
            <tr>
                <th>Ngày mua</th>
                <th>Tên người bán</th>
                <th>Địa chỉ</th>
                <th>Số CMT</th>
                <th>Tên mặt hàng</th>
                <th>SL</th>
                <th>Đơn giá</th>
                <th>Ghi chú</th>
                <th></th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
        <p><button type="button" onclick="addRow()">+ Thêm dòng</button></p>
        <button type="submit">Lưu và in</button>
    </form>
</div>
<script>
function addRow() {
    const tbody = document.querySelector('#items-table tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="date" name="item_date[]" required></td>
        <td><input type="text" name="seller_name[]" required></td>
        <td><input type="text" name="seller_address[]" required></td>
        <td><input type="text" name="seller_id_no[]" required></td>
        <td><input type="text" name="item_name[]" required></td>
        <td><input type="number" name="quantity[]" min="1" required></td>
        <td><input type="number" name="unit_price[]" min="0" step="1000" required></td>
        <td><input type="text" name="note[]"></td>
        <td><button type="button" onclick="this.closest('tr').remove()">Xóa</button></td>
    `;
    tbody.appendChild(tr);
}
addRow();
addRow();
</script>
</body>
</html>
