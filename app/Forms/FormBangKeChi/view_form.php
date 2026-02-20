<?php
/** @var array $definition */
$defaultUnit = 'VIỄN THÔNG QUẢNG NINH';
$defaultDept = 'VNPT VÂN ĐỒN - CÔ TÔ';
$defaultLeader = 'Lý Hoài Hiệp';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?= e($definition['name']) ?></title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<body>
<div class="container">
    <a href="index.php" class="back-link">← Về trang chủ</a>
    <h1><?= e($definition['name']) ?> (<?= e($definition['code']) ?>)</h1>

    <form action="submit.php?type=form_bang_ke_chi" method="post" class="panel" id="bangke-form">
        <div class="grid-2">
            <label>Ngày<input type="date" name="request_date" required></label>
            <label>Kính gửi (tự động)
                <input type="text" name="receiver_name" id="receiver_name" readonly>
            </label>
        </div>

        <label>Đơn vị<input type="text" name="unit_name" value="<?= e($defaultUnit) ?>" required></label>
        <label>Bộ phận<input type="text" name="department_name" id="department_name" value="<?= e($defaultDept) ?>" required></label>

        <div class="grid-2">
            <label>Họ và tên<input type="text" name="employee_name" id="employee_name" required></label>
            <label>Bộ phận công tác<input type="text" name="employee_department" value="Tổ kỹ thuật <?= e($defaultDept) ?>" required></label>
        </div>

        <label>Bằng chữ (tự động theo tổng tiền)
            <input type="text" name="amount_text" id="amount_text" readonly>
        </label>

        <div class="grid-2">
            <label>Người lập biểu (tự động = Họ và tên)
                <input type="text" name="signer_left" id="signer_left" readonly>
            </label>
            <label>Lãnh đạo đơn vị<input type="text" name="signer_right" value="<?= e($defaultLeader) ?>" required></label>
        </div>

        <h2>Danh sách chứng từ</h2>
        <table id="items-table">
            <thead>
            <tr>
                <th>Ký hiệu</th>
                <th>Số</th>
                <th>Ngày tháng</th>
                <th>Mã số thuế</th>
                <th>Nội dung chi</th>
                <th>Tiền chưa thuế</th>
                <th>VAT</th>
                <th>Tổng tiền</th>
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
function numberToVNWords(value) {
    const n = Math.round(Number(value || 0));
    if (!n) return 'Không đồng';
    const fmt = new Intl.NumberFormat('vi-VN');
    return fmt.format(n) + ' đồng';
}

function syncDerivedFields() {
    const dept = document.getElementById('department_name').value.trim();
    document.getElementById('receiver_name').value = dept ? `Giám đốc ${dept}` : 'Giám đốc';

    const employee = document.getElementById('employee_name').value.trim();
    document.getElementById('signer_left').value = employee;

    const totals = [...document.querySelectorAll('input[name="total_amount[]"]')]
        .reduce((sum, el) => sum + (parseFloat(el.value || '0') || 0), 0);
    document.getElementById('amount_text').value = numberToVNWords(totals);
}

function addRow() {
    const tbody = document.querySelector('#items-table tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input name="doc_symbol[]"></td>
        <td><input name="doc_number[]"></td>
        <td><input type="date" name="doc_date[]"></td>
        <td><input name="tax_code[]"></td>
        <td><input name="content[]" required></td>
        <td><input type="number" step="0.01" name="pre_tax_amount[]" required></td>
        <td><input type="number" step="0.01" name="vat_amount[]" value="0"></td>
        <td><input type="number" step="0.01" name="total_amount[]" required></td>
        <td><button type="button" onclick="this.closest('tr').remove(); syncDerivedFields();">Xóa</button></td>
    `;
    tbody.appendChild(tr);
    tr.querySelectorAll('input').forEach((el) => el.addEventListener('input', syncDerivedFields));
    syncDerivedFields();
}

document.getElementById('department_name').addEventListener('input', syncDerivedFields);
document.getElementById('employee_name').addEventListener('input', syncDerivedFields);
addRow();
syncDerivedFields();
</script>
</body>
</html>
