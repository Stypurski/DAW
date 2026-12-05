<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    $id = $_GET["id"] ?? "";

    if($id === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe o id do administrador"]);
        exit;
    }

    try{
        $sql = "SELECT id, email FROM adm
                WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $adm = $stmt->fetch();

        if($adm){
            echo json_encode($adm);
        }else{
            http_response_code(404);
            echo json_encode(["mensagem" => "Administrador não encontrado"]);
        }
        }catch(PDOException $e){
            http_response_code(500);
            echo json_encode(["mensagem" => "ERRO ao buscar administrador"]);
        }
  }

  
?>
