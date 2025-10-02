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

session_start();
$isAdmin = $_SESSION['isAdmin'];

$stmt = $conn->prepare("SELECT document_name, file_data FROM documents
                                      WHERE (reference_number = ? AND isPaused = FALSE) OR
                                            (reference_number = ? AND ? = 1)");
$stmt->bind_param("ssi", $refNumber, $refNumber, $isAdmin);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($documentName, $fileData);
    $stmt->fetch();

    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"$documentName\"");
    header("Content-Length: " . strlen($fileData));
    echo $fileData;
} else {
    $stmt->close();
    http_response_code(404);
    echo json_encode(['error' => 'Document could not be found or has been paused!']);
}

$conn->close();
$conn1->close();
?>
