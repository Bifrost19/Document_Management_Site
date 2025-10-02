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

$updateDownloadCount = $conn->prepare("UPDATE documents SET download_count = download_count + 1
                                               WHERE reference_number = ?");
$updateDownloadCount->bind_param("s", $refNumber);
$updateDownloadCount->execute();
$updateDownloadCount->close();
$conn->close();
?>