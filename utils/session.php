<?php
session_start();
if (isset($_SESSION['name']) && isset($_SESSION['category'])) {
    echo json_encode([
        "name" => $_SESSION['name'],
        "category" => $_SESSION['category']
    ]);
} else {
    echo json_encode([]);
}
?>
