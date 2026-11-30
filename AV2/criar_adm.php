<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if($email === "" || $senha === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha email e senha"]);
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    try{
        $sql = "INSERT INTO adm (email, senha)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $senhaHash]);

        echo json_encode(["mensagem" => "Administrador cadastrado"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao cadastrar administrador"]);
    }
}

  
?>
