<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$referenceNumber = $data['reference_number'] ?? null;
$is_archived = $data['isArchived'] ?? null;

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

if ($is_archived) {
    $stmt = $conn->prepare("UPDATE documents SET isArchived = TRUE WHERE reference_number = ?");
    $stmt->bind_param("s", $referenceNumber);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'File archived successfully.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error archiving file.']);
    }
    $stmt->close();
} else {
    $stmt = $conn->prepare("UPDATE documents SET isArchived = FALSE WHERE reference_number = ?");
    $stmt->bind_param("s", $referenceNumber);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'File unarchived successfully.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error unarchiving file.']);
    }
    $stmt->close();
}


$conn->close();
?>
