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

$data = json_decode(file_get_contents("php://input"), true);

try {
    // Haal social_creddit, created_at van username op uit database
    $pdo = require __DIR__ . '/database_connect.php';
    $statement = $pdo->prepare(
        "SELECT social_creddit, created_at FROM users WHERE username = :username"
    );
    $statement->execute([
        "username" => $data["name"]
    ]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        echo json_encode(["success" => false, "error" => "Gebruiker niet gevonden."]);
        exit();
    }

    echo json_encode(["success" => true, "social_creddit" => $user["social_creddit"], "created_at" => $user["created_at"]]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(["success" => false, "error" => "Er is iets misgegaan."]);
}
?>