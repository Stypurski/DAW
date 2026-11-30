<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $status = $_POST["status"] ?? "";

    $sql = "INSERT INTO cama (status) VALUES (?)";
  
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$status]);

    echo json_encode(["mensagem" => "Cama cadastrada"]);
}

  
?>
