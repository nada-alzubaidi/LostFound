<?php
// POST: يضيف بلاغ مفقود أو معثور عليه
// الحقول: report_type (Lost|Found), item_name, description, location, report_date (YYYY-MM-DD), contact_info
require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Use POST'], 405);
}

$type  = trim($_POST['report_type']  ?? '');
$name  = trim($_POST['item_name']    ?? '');
$desc  = trim($_POST['description']  ?? '');
$loc   = trim($_POST['location']     ?? '');
$date  = trim($_POST['report_date']  ?? '');
$phone = trim($_POST['contact_info'] ?? '');

$errors = [];
if (!in_array($type, ['Lost', 'Found'], true)) $errors[] = 'report_type must be Lost or Found';
if ($name === '' || mb_strlen($name) > 100)    $errors[] = 'item_name is required (max 100)';
if ($loc === ''  || mb_strlen($loc) > 100)     $errors[] = 'location is required (max 100)';
if ($phone === '' || mb_strlen($phone) > 100)  $errors[] = 'contact_info is required (max 100)';
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date)      $errors[] = 'report_date must be YYYY-MM-DD';

if ($errors) jsonResponse(['success' => false, 'errors' => $errors], 422);

try {
    $stmt = getDB()->prepare(
        'INSERT INTO items_reports (report_type, item_name, description, location, report_date, contact_info)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$type, $name, $desc, $loc, $date, $phone]);
    jsonResponse(['success' => true, 'report_id' => (int) getDB()->lastInsertId()], 201);
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => 'Database error'], 500);
}
