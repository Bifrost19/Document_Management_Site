<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true);
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

$usr_name = $data['user_name'];
$category = $data['category'];

$query1 = "DELETE FROM user_category_queries WHERE user_name = ? AND category = ?";
$stmt1 = $conn->prepare($query1);
$stmt1->bind_param("ss", $usr_name, $category);
$stmt1->execute();
$stmt1->close();

$query = "UPDATE users SET category = ? WHERE name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $category, $usr_name);
$stmt->execute();
$stmt->close();

$conn->close();
echo json_encode([
    "status" => "success"
]);
?>