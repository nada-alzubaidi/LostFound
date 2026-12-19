<?php

require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'error' => 'Use GET'], 405);
}

$q = trim($_GET['q'] ?? '');
$type = trim($_GET['type'] ?? '');

if (!in_array($type, ['', 'Lost', 'Found'], true)) {
    jsonResponse(['success' => false, 'error' => 'Invalid report type'], 400);
}

try {
    $sql = 'SELECT report_id, report_type, item_name,
                   description, location, report_date, contact_info
            FROM items_reports
            WHERE 1=1';

    $params = [];

    if ($type !== '') {
        $sql .= ' AND report_type = ?';
        $params[] = $type;
    }

    if ($q !== '') {
        $sql .= ' AND (item_name LIKE ? OR description LIKE ? OR location LIKE ?)';
        $search = '%' . $q . '%';
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
    }

    $sql .= ' ORDER BY report_id DESC';

    $stmt = getDB()->prepare($sql);
    $stmt->execute($params);

    $reports = $stmt->fetchAll();

    jsonResponse([
        'success' => true,
        'count' => count($reports),
        'reports' => $reports
    ]);

} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Database error'
    ], 500);
}
