<?php
session_start();
$username = $_SESSION['username'] ?? null;

// Return de username
$response = ["username" => $username];

// Stuur terug als JSON
header("Content-Type: application/json");
echo json_encode($response);
?>