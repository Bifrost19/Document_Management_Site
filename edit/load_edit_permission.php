<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);

session_start();

$referenceNumber = $data['reference_number'];
$userName = $_SESSION['name'];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

$query = "SELECT may_edit FROM file_access WHERE file_ref_number = ? AND user_name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $referenceNumber, $userName);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc()["may_edit"];

echo $result;
$stmt->close();
$conn->close();
?>