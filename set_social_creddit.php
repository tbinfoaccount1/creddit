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
if (
    // Als data niet in de juiste vorm is: foutmelding
    !is_array($data)
    || !isset($data["username"], $data["amount"])
) {
    echo json_encode(["success" => false, "error" => "Ongeldige berichtgegevens."]);
    exit();
}

try {
    // Zet in database
    $pdo = require __DIR__ . '/database_connect.php';
    $statement = $pdo->prepare(
        "INSERT INTO users (username, social_creddit) VALUES (:username, :amount)
        ON DUPLICATE KEY UPDATE social_creddit = :amount"
    );
    $statement->execute([
        "username" => $data["username"],
        "amount" => $data["amount"]
    ]);

    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(["success" => false, "error" => "Bericht opslaan is mislukt."]);
}
?>