<?php
require_once '../config_files/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

session_start();
if (!isset($_SESSION['name']) || !$_SESSION['isAdmin']) {
    http_response_code(403);
    exit;
}

$fileRefNumber = $_GET['file_ref_number'];
$adminCategory = $_SESSION['category'];

$otherQuery = "SELECT u.name, u.category,
                EXISTS(SELECT 1 FROM file_access fa WHERE fa.file_ref_number = ? AND fa.user_name = u.name) AS hasAccess,
                EXISTS(SELECT 1 FROM file_access fa WHERE fa.file_ref_number = ? AND fa.user_name = u.name AND fa.may_edit = 1) AS may_edit
                FROM users u
                WHERE (u.category = ? OR ? = 'Main admin') AND u.isAdmin = FALSE";

$stmt = $conn->prepare($otherQuery);
$stmt->bind_param("ssss", $fileRefNumber, $fileRefNumber, $adminCategory, $adminCategory);
$stmt->execute();

$result = $stmt->get_result();
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$stmt->close();
$conn->close();
echo json_encode($users);
?>
