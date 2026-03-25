<?php
include("config/db.php");

$nombre = "Admin";
$email = "admin@farmacia.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES ('$nombre', '$email', '$password')";

if ($conn->query($sql)) {
    echo "✅ Usuario creado correctamente";
} else {
    echo "❌ Error: " . $conn->error;
}