<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id_quarto = $_POST["id_quarto"] ?? "";
    $status = trim($_POST["status"] ?? "disponivel");

    if($id_quarto === "" || $status === ""){
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe id_quarto e status"]);
        exit;
    }

    try{
        $sql = "INSERT INTO cama (id_quarto, status) VALUES (?, ?)";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_quarto, $status]);

        echo json_encode(["mensagem" => "Cama cadastrada"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao cadastrar cama (verifique se o id_quarto existe)"]);
    }
}

  
?>
