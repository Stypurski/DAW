<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if($id === "" || $email === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe id e email"]);
        exit;
    }

    try{
        if($senha !== ""){
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "UPDATE adm SET email = ?, senha = ?
                    WHERE id = ?";
          
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, $senhaHash, $id]);
        }else{
            $sql = "UPDATE adm SET email = ?
                    WHERE id = ?";
          
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, $id]);
        }

        echo json_encode(["mensagem" => "Administrador atualizado"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao atualizar administrador"]);
    }
}

  
?>
