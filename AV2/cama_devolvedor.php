<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    $id = $_GET["id"] ?? "";

  
    if($id === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe o id da cama"]);
      
        exit;
    }

  
    try{
  
        $sql = "SELECT id, id_quarto, tipo, posicao, localizacao, status FROM cama WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $cama = $stmt->fetch();

      
        if($cama){
          
            echo json_encode($cama);
        }else{
          
            http_response_code(404);
            echo json_encode(["mensagem" => "Cama não encontrada"]);
        }
      
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao buscar cama"]);
    }
  
}

  
?>
