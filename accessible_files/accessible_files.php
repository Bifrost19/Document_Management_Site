<?php
require_once '../config_files/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}

session_start();
if (!isset($_SESSION['name'])) {
    echo json_encode([]);
    exit;
}

$user_name = $_SESSION['name'];
$query1 = "SELECT file_ref_number, user_name, may_edit FROM file_access 
                                    JOIN documents ON reference_number = file_ref_number
                                    JOIN users u ON user_name = name
                                    WHERE (user_name = ? AND isArchived = FALSE) OR (user_name = ? AND u.isAdmin = TRUE)";
$stmt1 = $conn->prepare($query1);
$stmt1->bind_param("ss", $user_name, $user_name);
$stmt1->execute();

$file_ref_nums = [];
$result = $stmt1->get_result();
while ($row = $result->fetch_assoc()) {
    $file_ref_nums[] = [
        'file_ref_number' => $row['file_ref_number'],
        'hasAccess' => true,
        'mayEdit' => $row['may_edit'],
    ];
    
}

$files = [];
foreach ($file_ref_nums as $file_ref_num) {
    $query = "SELECT document_name, reference_number, isArchived, isPaused FROM documents WHERE reference_number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $file_ref_num["file_ref_number"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $row1 = $result->fetch_assoc();
    $files[] = [
        'document_name' => $row1['document_name'],
        'reference_number' => $row1['reference_number'],
        'isArchived' => $row1['isArchived'],
        'isPaused' => $row1['isPaused']
    ];
    $stmt->close();
}
$conn->close();
echo json_encode($files);
?>