<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $email = $_POST["email"] ?? "";
    $senha = $_POST["senha"] ?? "";

    $sql = "INSERT INTO perguntas (email, senha)
            VALUES (?, ?)";

  
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email, $senha]);

    echo json_encode(["mensagem" => "Administrador cadastrado"]);
}

  
?>
