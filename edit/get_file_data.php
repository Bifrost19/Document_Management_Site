<?php
require_once '../config_files/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

$referenceNumber = $_GET['reference_number'];

$query1 = "SELECT * FROM documents WHERE reference_number = ?";
$stmt1 = $conn->prepare($query1);
$stmt1->bind_param("s", $referenceNumber);
$stmt1->execute();
$result = $stmt1->get_result()->fetch_assoc();

$files[] = [
    'document_name' => $result['document_name'],
    'category' => $result['category'],
    'upload_date' => $result['upload_date'],
    'preview_count' => $result['preview_count'],
    'download_count' => $result['download_count'],
    'edit_count' => $result['edit_count'],
    'description' => $result['description']
];

echo json_encode($files);
$stmt1->close();
$conn->close();
?>