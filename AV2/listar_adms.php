<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    try{
        $sql = "SELECT id, email FROM adm ORDER BY id ASC";
      
        $stmt = $pdo->query($sql);
        $adms = $stmt->fetchAll();

        echo json_encode($adms);
    }catch(PDOException $e){
        http_response_code(500);
        echo json_encode(["mensagem" => "Erro ao listar administradores"]);
    }
}

  
?>
