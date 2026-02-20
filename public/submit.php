<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/helpers.php';

$forms = require __DIR__ . '/../app/Forms/registry.php';
$type = $_GET['type'] ?? '';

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php?type=' . urlencode($type));
    exit;
}

try {
    if ($type === 'form_01_tndn') {
        $items = [];
        foreach (($_POST['item_date'] ?? []) as $i => $itemDate) {
            $sellerName = trim($_POST['seller_name'][$i] ?? '');
            if ($sellerName === '') { continue; }
            $items[] = [
                'item_date' => $itemDate,
                'seller_name' => $sellerName,
                'seller_address' => trim($_POST['seller_address'][$i] ?? ''),
                'seller_id_no' => trim($_POST['seller_id_no'][$i] ?? ''),
                'item_name' => trim($_POST['item_name'][$i] ?? ''),
                'quantity' => (float) ($_POST['quantity'][$i] ?? 0),
                'unit_price' => (float) ($_POST['unit_price'][$i] ?? 0),
                'note' => trim($_POST['note'][$i] ?? ''),
            ];
        }
        $id = form01_save([
            'report_date' => $_POST['report_date'] ?? '',
            'tax_code' => trim($_POST['tax_code'] ?? ''),
            'company_name' => trim($_POST['company_name'] ?? ''),
            'company_address' => trim($_POST['company_address'] ?? ''),
            'purchase_location' => trim($_POST['purchase_location'] ?? ''),
            'buyer_manager' => trim($_POST['buyer_manager'] ?? ''),
            'director_name' => trim($_POST['director_name'] ?? ''),
            'items' => $items,
        ]);
    } elseif ($type === 'form_bang_ke_chi') {
        $items = [];
        $sumTotal = 0.0;
        foreach (($_POST['content'] ?? []) as $i => $content) {
            if (trim((string) $content) === '') { continue; }
            $lineTotal = (float) ($_POST['total_amount'][$i] ?? 0);
            $items[] = [
                'doc_symbol' => trim($_POST['doc_symbol'][$i] ?? ''),
                'doc_number' => trim($_POST['doc_number'][$i] ?? ''),
                'doc_date' => trim($_POST['doc_date'][$i] ?? ''),
                'tax_code' => trim($_POST['tax_code'][$i] ?? ''),
                'content' => trim($content),
                'pre_tax_amount' => (float) ($_POST['pre_tax_amount'][$i] ?? 0),
                'vat_amount' => (float) ($_POST['vat_amount'][$i] ?? 0),
                'total_amount' => $lineTotal,
            ];
            $sumTotal += $lineTotal;
        }

        $departmentName = trim($_POST['department_name'] ?? '');
        $employeeName = trim($_POST['employee_name'] ?? '');

        $id = bangke_save([
            'request_date' => $_POST['request_date'] ?? '',
            'unit_name' => trim($_POST['unit_name'] ?? ''),
            'department_name' => $departmentName,
            'receiver_name' => 'Giám đốc ' . $departmentName,
            'employee_name' => $employeeName,
            'employee_department' => trim($_POST['employee_department'] ?? ''),
            'amount_text' => vn_money_words((int) round($sumTotal)),
            'signer_left' => $employeeName,
            'signer_right' => trim($_POST['signer_right'] ?? ''),
            'items' => $items,
        ]);
    } elseif ($type === 'form_phieu_chi') {
        $id = phieuchi_save([
            'voucher_date' => $_POST['voucher_date'] ?? '',
            'voucher_no' => trim($_POST['voucher_no'] ?? ''),
            'unit_name' => trim($_POST['unit_name'] ?? ''),
            'department_name' => trim($_POST['department_name'] ?? ''),
            'receiver_name' => trim($_POST['receiver_name'] ?? ''),
            'receiver_address' => trim($_POST['receiver_address'] ?? ''),
            'reason' => trim($_POST['reason'] ?? ''),
            'amount' => (float) ($_POST['amount'] ?? 0),
            'amount_text' => trim($_POST['amount_text'] ?? ''),
            'attached_docs' => trim($_POST['attached_docs'] ?? ''),
            'director_name' => trim($_POST['director_name'] ?? ''),
            'chief_accountant_name' => trim($_POST['chief_accountant_name'] ?? ''),
            'cashier_name' => trim($_POST['cashier_name'] ?? ''),
            'creator_name' => trim($_POST['creator_name'] ?? ''),
            'receiver_sign_name' => trim($_POST['receiver_sign_name'] ?? ''),
        ]);
    } else {
        throw new RuntimeException('Chưa cấu hình submit cho biểu mẫu này.');
    }

    header('Location: print.php?type=' . urlencode($type) . '&id=' . $id);
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Không thể lưu dữ liệu: ' . $e->getMessage();
}
