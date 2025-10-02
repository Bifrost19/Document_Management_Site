<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$referenceNumber = $data['reference_number'] ?? null;
$is_paused = $data['isPaused'] ?? null;

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

if ($is_paused) {

    $stmt = $conn->prepare("UPDATE documents SET isPaused = TRUE WHERE reference_number = ?");
    $stmt->bind_param("s", $referenceNumber);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'File paused successfully.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error pausing file.']);
    }
    $stmt->close();
} else{

    $stmt = $conn->prepare("UPDATE documents SET isPaused = FALSE WHERE reference_number = ?");
    $stmt->bind_param("s", $referenceNumber);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'File unpaused successfully.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error unpausing file.']);
    }
    $stmt->close();
}


$conn->close();
?>
