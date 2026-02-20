<?php

declare(strict_types=1);

require_once __DIR__ . '/../../Core/Database.php';

function form01_save(array $input): int
{
    $mysqli = db();

    $mysqli->begin_transaction();
    try {
        $stmt = $mysqli->prepare('INSERT INTO purchase_reports (form_type, report_date, tax_code, company_name, company_address, purchase_location, buyer_manager, director_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $formType = 'form_01_tndn';
        $stmt->bind_param(
            'ssssssss',
            $formType,
            $input['report_date'],
            $input['tax_code'],
            $input['company_name'],
            $input['company_address'],
            $input['purchase_location'],
            $input['buyer_manager'],
            $input['director_name']
        );
        $stmt->execute();
        $reportId = (int) $mysqli->insert_id;

        $itemStmt = $mysqli->prepare('INSERT INTO purchase_report_items (report_id, item_date, seller_name, seller_address, seller_id_no, item_name, quantity, unit_price, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');

        foreach ($input['items'] as $item) {
            $itemStmt->bind_param(
                'isssssdds',
                $reportId,
                $item['item_date'],
                $item['seller_name'],
                $item['seller_address'],
                $item['seller_id_no'],
                $item['item_name'],
                $item['quantity'],
                $item['unit_price'],
                $item['note']
            );
            $itemStmt->execute();
        }

        $mysqli->commit();
        return $reportId;
    } catch (Throwable $e) {
        $mysqli->rollback();
        throw $e;
    }
}

function form01_find(int $id): ?array
{
    $mysqli = db();

    $stmt = $mysqli->prepare('SELECT * FROM purchase_reports WHERE id = ? AND form_type = ?');
    $type = 'form_01_tndn';
    $stmt->bind_param('is', $id, $type);
    $stmt->execute();
    $report = $stmt->get_result()->fetch_assoc();

    if (!$report) {
        return null;
    }

    $itemsStmt = $mysqli->prepare('SELECT * FROM purchase_report_items WHERE report_id = ? ORDER BY id');
    $itemsStmt->bind_param('i', $id);
    $itemsStmt->execute();
    $items = $itemsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

    return ['report' => $report, 'items' => $items];
}

function form01_search(?string $keyword = null): array
{
    $mysqli = db();
    $type = 'form_01_tndn';

    if ($keyword) {
        $sql = 'SELECT id, report_date, tax_code, company_name, buyer_manager, created_at
                FROM purchase_reports
                WHERE form_type = ? AND (tax_code LIKE ? OR company_name LIKE ? OR buyer_manager LIKE ?)
                ORDER BY id DESC LIMIT 100';
        $like = '%' . $keyword . '%';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ssss', $type, $like, $like, $like);
    } else {
        $sql = 'SELECT id, report_date, tax_code, company_name, buyer_manager, created_at
                FROM purchase_reports
                WHERE form_type = ?
                ORDER BY id DESC LIMIT 100';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $type);
    }

    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
