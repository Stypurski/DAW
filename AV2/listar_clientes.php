<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    try{
        $sql = "SELECT id, nome, cpf, telefone, email FROM cliente ORDER BY nome ASC";
      
        $stmt = $pdo->query($sql);
        $clientes = $stmt->fetchAll();

        echo json_encode($clientes);
    }catch(PDOException $e){
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao listar clientes"]);
    }
}

  
?>
