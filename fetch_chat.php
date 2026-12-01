<?php
header("Content-Type: application/json");

session_start();
if (!isset($_SESSION['username'])) {
    // Niet ingelogd
    echo json_encode(["success" => false, "error" => "Niet ingelogd."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Verkeerde method
    echo json_encode(["success" => false, "error" => "Ongeldige aanvraagmethode."]);
    exit();
}

$history = [];
try {
    // Haal messages op uit database
    $pdo = require __DIR__ . '/database_connect.php';
    $statement = $pdo->query(
        "SELECT username, message FROM messages ORDER BY id ASC"
    );
    $history = $statement->fetchAll();

    echo json_encode(["success" => true, "history" => $history]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Chatgeschiedenis ophalen is mislukt."]);
}
?>