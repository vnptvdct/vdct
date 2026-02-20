<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Core/Database.php';

function phieuchi_save(array $input): int
{
    $mysqli = db();
    $stmt = $mysqli->prepare('INSERT INTO payment_vouchers (voucher_date, voucher_no, unit_name, department_name, receiver_name, receiver_address, reason, amount, amount_text, attached_docs, director_name, chief_accountant_name, cashier_name, creator_name, receiver_sign_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param(
        'sssssssdsssssss',
        $input['voucher_date'],
        $input['voucher_no'],
        $input['unit_name'],
        $input['department_name'],
        $input['receiver_name'],
        $input['receiver_address'],
        $input['reason'],
        $input['amount'],
        $input['amount_text'],
        $input['attached_docs'],
        $input['director_name'],
        $input['chief_accountant_name'],
        $input['cashier_name'],
        $input['creator_name'],
        $input['receiver_sign_name']
    );
    $stmt->execute();
    return (int) $mysqli->insert_id;
}

function phieuchi_find(int $id): ?array
{
    $mysqli = db();
    $stmt = $mysqli->prepare('SELECT * FROM payment_vouchers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

function phieuchi_search(?string $keyword = null): array
{
    $mysqli = db();
    if ($keyword) {
        $like = '%' . $keyword . '%';
        $stmt = $mysqli->prepare('SELECT id, voucher_date, voucher_no, receiver_name, reason, created_at FROM payment_vouchers WHERE receiver_name LIKE ? OR voucher_no LIKE ? ORDER BY id DESC LIMIT 100');
        $stmt->bind_param('ss', $like, $like);
    } else {
        $stmt = $mysqli->prepare('SELECT id, voucher_date, voucher_no, receiver_name, reason, created_at FROM payment_vouchers ORDER BY id DESC LIMIT 100');
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
