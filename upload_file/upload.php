<?php
require_once '../config_files/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $referenceNumber = substr(md5(uniqid(mt_rand(), true)), 0, 10);
        $documentName = $_FILES['document']['name'];
        $category = $_POST['category'] ?? null;
        $fileData = file_get_contents($_FILES['document']['tmp_name']);
        $fileSize = $_FILES['document']['size'];
        $accessCode = substr(md5(uniqid(mt_rand(), true)), 0, 10); // Generate unique access code

        $admins = [];
        if ($category) {
            $stmt = $conn->prepare("SELECT name FROM users WHERE isAdmin = TRUE AND (category = ? OR category = 'Main admin')");
            $stmt->bind_param("s", $category);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $admins[] = $row['name'];
            }
            $stmt->close();
        }

        session_start();
        if(!in_array($_SESSION['name'], $admins)){
            $admins[] = $_SESSION['name'];
        }
        
        $stmt = $conn->prepare("INSERT INTO documents (reference_number, document_name, category, access_code, size, file_data) VALUES (?, ?, ?, ?, ?, ?)");
        $null = null; 
        $stmt->bind_param("ssssdb", $referenceNumber, $documentName, $category, $accessCode, $fileSize, $null);
        $stmt->send_long_data(5, $fileData); 

        if ($stmt->execute()) {
            foreach ($admins as $admin) {
                $adminQuery = $conn->prepare("INSERT INTO file_access (file_ref_number, user_name, may_edit) VALUES (?, ?, 1)");
                $adminQuery->bind_param("ss", $referenceNumber, $admin);
                $adminQuery->execute();
                $adminQuery->close();
            }

            echo json_encode([
                "status" => "success",
                "message" => "Document uploaded successfully.",
                "referenceNumber" => $referenceNumber,
                "accessCode" => $accessCode
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to upload document."]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid file upload."]);
    }
}

$conn->close();
?>
