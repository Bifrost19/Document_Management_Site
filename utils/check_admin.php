<?php
session_start();

if (!isset($_SESSION['isAdmin'])) {
    echo json_encode(['isAdmin' => false]);
    exit;
}

echo json_encode(['isAdmin' => (bool)$_SESSION['isAdmin']]);
?>
