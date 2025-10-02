<?php
require_once '../config_files/config.php';
$input = file_get_contents('php://input');
$data = json_decode($input, true); 

$referenceNumber = $data['referenceNumber'] ?? null;
$accessCode = $data['accessCode'] ?? null;

if (!$referenceNumber || !$accessCode) {
    die(json_encode(["error" => "Reference number and access code are required."]));
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$query = "SELECT document_name, category, upload_date, size, preview_count, download_count, edit_count, 
                                                last_edit_date, isPaused, isArchived, last_edit_user, description 
                                                FROM documents WHERE reference_number = ? AND access_code = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $referenceNumber, $accessCode);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($fileName, $category, $uploadDate, $size, $preview_count, $download_count,
                        $edit_count, $last_edit_date, $isPaused, $isArchived, $lastEditUser, $description);
    $stmt->fetch();

    echo json_encode([
        "fileName" => $fileName,
        "category" => $category,
        "uploadDate" => $uploadDate,
        "size"=> $size,
        "preview_count"=> $preview_count,
        "download_count"=> $download_count,
        "edit_count"=> $edit_count,
        "last_edit_date"=> $last_edit_date,
        "isPaused"=> $isPaused,
        "isArchived"=> $isArchived,
        "last_edit_user"=> $lastEditUser,
        "description"=> $description
    ]);
} else {
    echo json_encode(["error" => "File not found or access code is incorrect."]);
}

$stmt->close();
$conn->close();
?>
