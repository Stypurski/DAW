<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";

    if($id === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe o id da cama"]);
        exit;
    }

    try{
        $sql = "DELETE FROM cama WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode(["mensagem" => "Cama excluída"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao excluir cama"]);
    }
}

  
?>
