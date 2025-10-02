<?php
require_once '../config_files/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

session_start();
$data = json_decode(file_get_contents('php://input'), true);

$fileRefNumber = $data['file_ref_number'];
$changes = $data['changes'];
$conn->begin_transaction();

try {
    foreach ($changes as $change) {
        $userName = $change['userName'];
        $hasAccess = $change['hasAccess'];
        $mayEdit = $change['mayEdit'];

        $queryDelete = "DELETE FROM file_access WHERE file_ref_number = ? AND user_name = ?";
        $stmt = $conn->prepare($queryDelete);
        $stmt->bind_param("ss", $fileRefNumber, $userName);
        $stmt->execute();

        if ($hasAccess == TRUE) {
            $queryInsert = "INSERT INTO file_access (file_ref_number, user_name, may_edit) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($queryInsert);
            $stmt->bind_param("sss", $fileRefNumber, $userName, $mayEdit);
            $stmt->execute();
            $conn->commit();
        }
        else {
            $conn->commit();
        }
    }

    echo json_encode(['success' => true]);
    exit();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
    exit();
}
?>
