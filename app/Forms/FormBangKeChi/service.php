<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Core/Database.php';

function bangke_save(array $input): int
{
    $mysqli = db();
    $mysqli->begin_transaction();

    try {
        $stmt = $mysqli->prepare('INSERT INTO payment_requests (request_date, unit_name, department_name, receiver_name, employee_name, employee_department, amount_text, signer_left, signer_right) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param(
            'sssssssss',
            $input['request_date'],
            $input['unit_name'],
            $input['department_name'],
            $input['receiver_name'],
            $input['employee_name'],
            $input['employee_department'],
            $input['amount_text'],
            $input['signer_left'],
            $input['signer_right']
        );
        $stmt->execute();
        $id = (int) $mysqli->insert_id;

        $rowStmt = $mysqli->prepare('INSERT INTO payment_request_items (request_id, doc_symbol, doc_number, doc_date, tax_code, content, pre_tax_amount, vat_amount, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($input['items'] as $item) {
            $rowStmt->bind_param(
                'isssssddd',
                $id,
                $item['doc_symbol'],
                $item['doc_number'],
                $item['doc_date'],
                $item['tax_code'],
                $item['content'],
                $item['pre_tax_amount'],
                $item['vat_amount'],
                $item['total_amount']
            );
            $rowStmt->execute();
        }

        $mysqli->commit();
        return $id;
    } catch (Throwable $e) {
        $mysqli->rollback();
        throw $e;
    }
}

function bangke_find(int $id): ?array
{
    $mysqli = db();
    $stmt = $mysqli->prepare('SELECT * FROM payment_requests WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $report = $stmt->get_result()->fetch_assoc();

    if (!$report) {
        return null;
    }

    $itemStmt = $mysqli->prepare('SELECT * FROM payment_request_items WHERE request_id = ? ORDER BY id');
    $itemStmt->bind_param('i', $id);
    $itemStmt->execute();

    return ['report' => $report, 'items' => $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC)];
}

function bangke_search(?string $keyword = null): array
{
    $mysqli = db();
    if ($keyword) {
        $sql = 'SELECT id, request_date, employee_name, receiver_name, created_at FROM payment_requests WHERE employee_name LIKE ? OR receiver_name LIKE ? ORDER BY id DESC LIMIT 100';
        $like = '%' . $keyword . '%';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ss', $like, $like);
    } else {
        $stmt = $mysqli->prepare('SELECT id, request_date, employee_name, receiver_name, created_at FROM payment_requests ORDER BY id DESC LIMIT 100');
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
