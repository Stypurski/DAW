<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";

    if($id === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe o id do quarto"]);
        exit;
    }

    try{
        $sql = "DELETE FROM quarto WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode(["mensagem" => "Quarto excluido"]);
      
    }catch(PDOException $e){
      
        http_response_code(400);
      
        echo json_encode(["mensagem" => "ERRO ao excluir quarto (verifique se existem camas vinculadas)"]);
    }
}

  
?>
