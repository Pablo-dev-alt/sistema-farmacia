<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
if (!$stmt) {
    header("Location: index.php");
    exit();
}

$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit();
