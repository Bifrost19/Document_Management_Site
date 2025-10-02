<?php
require_once '../config_files/config.php';
session_start();

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $name = $_POST['name'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        $category = $_POST['category'] ?? 'No category';

        $nameQuery = $conn->prepare("SELECT * FROM users WHERE name = ?");
        $nameQuery->bind_param('s', $name);
        $nameQuery->execute();
        $result = $nameQuery->get_result()->num_rows;

        if($result == 1)
        {
            echo "<script>alert('Already exists a user with same name.'); window.location.href='../authentication/register.html';</script>";
            exit;
        }

        if ($password !== $confirmPassword) {
            echo "<script>alert('Passwords do not match.'); window.location.href='../authentication/register.html';</script>";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, password, category) VALUES (?, ?, 'no category')");
        $stmt->bind_param("ss", $name, $hashedPassword);

        if ($stmt->execute()) {
            $userCategoryQuery = $conn->prepare("INSERT INTO user_category_queries (user_name, category) VALUES (?, ?)");
            $userCategoryQuery->bind_param("ss", $name, $category);
            $userCategoryQuery->execute();
            $userCategoryQuery->close();

            $_SESSION['name'] = $name;
            $_SESSION['category'] = 'no category';
            $_SESSION['isAdmin'] = FALSE;
            header("Location: ../upload_file/upload_file.html");
            exit;
        } else {
            echo "<script>alert('Registration failed.'); window.location.href='../authentication/register.html';</script>";
        }
        $stmt->close();

    } elseif ($action === 'login') {
        $name = $_POST['name'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT password, category, isAdmin FROM users WHERE name = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['name'] = $name;
                $_SESSION['category'] = $row['category'];
                $_SESSION['isAdmin'] = $row['isAdmin'];
                header("Location: ../upload_file/upload_file.html");
                exit;
            } else {
                echo "<script>alert('Incorrect password.'); window.location.href='../authentication/login.html';</script>";
            }
        } else {
            echo "<script>alert('User not found.'); window.location.href='../authentication/login.html';</script>";
        }
        $stmt->close();
    }
}
$conn->close();
?>
