<?php

header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$banco = "sistema";
$usuario = "root";
$senha= "";

date_default_timezone_set('America/Sao_Paulo');

try{
  
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}catch(PDOException $e){
  
    http_response_code(500);
    echo json_encode(["mensagem" => "Erro na conexao com banco: " . $e->getMessage()]);
    exit;
}
