<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

## tava dando erro em todas ent mudei pra isso VV
require_once __DIR__ . '/../config/db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// se for OPTIONS, apenas responde e finaliza
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

header("Content-Type: application/json; charset=UTF-8");

$response = ["success" => false, "message" => ""];

$data = json_decode(file_get_contents("php://input"), true);

file_put_contents("php://stderr", print_r($data, true));


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($data['username'] ?? "");
    $email    = trim($data['email'] ?? "");
    $password = $data['password'] ?? "";
    $confirm  = $data['confirm'] ?? "";

    if (!$username || !$email || !$password || !$confirm) {
        $response["message"] = "Preencha todos os campos!";
        echo json_encode($response);
        exit;
    }

    if ($password !== $confirm) {
        $response["message"] = "As senhas não coincidem!";
        echo json_encode($response);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hash]);

        $response["success"] = true;
        $response["message"] = "Usuário registrado com sucesso!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $response["message"] = "Usuário ou email já existe!";
        } else {
            $response["message"] = "Erro: " . $e->getMessage();
        }
    }
}

echo json_encode($response);
