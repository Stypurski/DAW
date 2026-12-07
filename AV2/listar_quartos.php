<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    try{
      
        $sql = "SELECT id, numero, capacidade, banheiro, sol, valor_diaria, descricao FROM quarto ORDER BY id ASC";
      
        $stmt = $pdo->query($sql);
        $quartos = $stmt->fetchAll();

        echo json_encode($quartos);
      
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao listar quartos"]);
    }
}

  
?>
