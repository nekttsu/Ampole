<?php
header("Content-Type: application/json");
require_once '/var/www/config/db.php';
require_once __DIR__ . "/cors.php";

$stmt = $pdo->query("SELECT id, descricao, valor, data FROM transacoes");
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($dados);
