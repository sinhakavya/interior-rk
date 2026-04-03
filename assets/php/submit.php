<?php
/* =============================================
   RK Interiors — submit.php
   Place at: /assets/php/submit.php
   This receives the popup form data via AJAX
   and saves it to the MySQL database.
   ============================================= */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once $_SERVER['DOCUMENT_ROOT'] . '/contactdetails/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON.']);
    exit;
}

/* Sanitize */
function clean($val) {
    return htmlspecialchars(strip_tags(trim($val ?? '')));
}

$name        = clean($data['name']);
$phone       = clean($data['phone']);
$email       = clean($data['email']);
$projectType = clean($data['projectType']);
$budget      = clean($data['budget']);
$services    = clean($data['services']);
$message     = clean($data['message']);

if (!$name || !$phone) {
    echo json_encode(['success' => false, 'message' => 'Name and phone are required.']);
    exit;
}

try {
    $db   = getDB();
    $stmt = $db->prepare("
        INSERT INTO enquiries (name, phone, email, project_type, budget, services, message)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('sssssss', $name, $phone, $email, $projectType, $budget, $services, $message);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Enquiry saved successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
