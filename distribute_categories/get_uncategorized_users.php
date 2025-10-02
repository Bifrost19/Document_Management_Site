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

$adminCategory = $_SESSION['category'];

$query = "
    SELECT user_name, category
    FROM user_category_queries
    WHERE category = ? OR ? = 'Main admin'";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $adminCategory, $adminCategory);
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
