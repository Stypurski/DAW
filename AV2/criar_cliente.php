<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $nome = trim($_POST["nome"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if($nome === "" || $cpf === "" || $telefone === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha os campos obrigatorios"]);
      
        exit;
    }

  
    try{
      
        $sql = "INSERT INTO cliente (nome, cpf, telefone, email) VALUES (?, ?, ?, ?)";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $cpf, $telefone, $email]);

        echo json_encode(["mensagem" => "Cliente cadastrado"]);
      
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao cadastrar cliente (verifique se o CPF ja existe)"]);
    }
}

  
?>
