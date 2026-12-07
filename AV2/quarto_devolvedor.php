<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    $id = $_GET["id"] ?? "";

    if($id === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe o id do quarto"]);
        exit;
    }

    try{
        $sql = "SELECT id, numero, capacidade, banheiro, sol, valor_diaria, descricao FROM quarto
                WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $quarto = $stmt->fetch();

        if($quarto){
          
            echo json_encode($quarto);
        }else{
          
            http_response_code(404);
            echo json_encode(["mensagem" => "Quarto não encontrado"]);
        }
      
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao buscar quarto"]);
    }

}

  
?>
