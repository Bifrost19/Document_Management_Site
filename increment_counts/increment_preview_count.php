<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$refNumber = $data['reference_number'];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

$updatePreviewCount = $conn->prepare("UPDATE documents SET preview_count = preview_count + 1
                                                              WHERE reference_number = ?");
$updatePreviewCount->bind_param("s", $refNumber);
$updatePreviewCount->execute();
$updatePreviewCount->close();
$conn->close();
?>
