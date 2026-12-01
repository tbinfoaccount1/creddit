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
    || !isset($data["name"], $data["message"])
    || !is_string($data["name"])
    || !is_string($data["message"])
    || $data["name"] === ""
    || $data["message"] === ""
    || !preg_match('/\A[0-9a-f]+\z/i', $data["name"])
    || !preg_match('/\A[0-9a-f]+\z/i', $data["message"])
) {
    echo json_encode(["success" => false, "error" => "Ongeldige berichtgegevens."]);
    exit();
}

try {
    // Zet in database
    $pdo = require __DIR__ . '/database_connect.php';
    $statement = $pdo->prepare(
        "INSERT INTO messages (username, message) VALUES (:username, :message)"
    );
    $statement->execute([
        "username" => $data["name"],
        "message" => $data["message"]
    ]);

    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(["success" => false, "error" => "Bericht opslaan is mislukt."]);
}
?>