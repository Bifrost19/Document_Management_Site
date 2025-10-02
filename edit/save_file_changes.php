<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);

session_start();

$referenceNumber = $data['reference_number'];
$changes = $data['changes'];
$userName = $_SESSION['name'];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

$updateFields = [];
$updateValues = [];

foreach ($changes as $field => $value) {
    if (array_key_exists($field, $changes)) {
        $updateFields[] = "$field = ?";
        $updateValues[] = $value;
    }
}

if (!empty($updateFields)) {
    $updateValues[] = $userName;
    $updateValues[] = $referenceNumber; 
    $sql = "UPDATE documents SET " . implode(", ", $updateFields) . ", edit_count = edit_count + 1, last_edit_user = ?, last_edit_date = NOW() WHERE reference_number = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute($updateValues);

    echo json_encode(['success' => true, 'message' => 'Document updated successfully.']);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No valid fields to update.']);
}


