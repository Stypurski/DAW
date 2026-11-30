<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";
    $id_quarto = $_POST["id_quarto"] ?? "";
    $status = trim($_POST["status"] ?? "");

    if($id === "" || $id_quarto === "" || $status === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe id, id_quarto e status"]);
        exit;
    }

    try{
        $sql = "UPDATE cama SET id_quarto = ?, status = ?
                WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_quarto, $status, $id]);

        echo json_encode(["mensagem" => "Cama atualizada"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao atualizar cama (verifique se o id_quarto existe)"]);
    }
}

  
?>
