<?php
## tava dando erro em todas ent mudei pra isso VV
require_once __DIR__ . '/../config/db.php';


header("Content-Type: application/json; charset=UTF-8");

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// se for OPTIONS, apenas responde e finaliza
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$response = ["success" => false, "message" => ""];

$data = json_decode(file_get_contents("php://input"), true);

## var_dump($data);
## exit;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($data['username'] ?? "");
    $password = $data['password'] ?? "";

    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        $response["success"] = true;
        $response["message"] = "Login realizado!";
    } else {
        $response["message"] = "Usuário ou senha incorretos!";
    }
}

echo json_encode($response);
