<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    try{
      
        $sql = "SELECT id, id_quarto, tipo, posicao, localizacao, status FROM cama ORDER BY id ASC";
      
        $stmt = $pdo->query($sql);
        $camas = $stmt->fetchAll();

        echo json_encode($camas);
      
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao listar camas"]);
    }
  
}

  
?>
