<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";
    $id_quarto = $_POST["id_quarto"] ?? "";
    $tipo = trim($_POST["tipo"] ?? "");
    $posicao = trim($_POST["posicao"] ?? "baixo");
    $localizacao = trim($_POST["localizacao"] ?? "");
    $status = trim($_POST["status"] ?? "");

    if($id === "" || $id_quarto === "" || $tipo === "" || $localizacao === "" || $status === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha todos os campos"]);
      
        exit;
    }

  
    if($tipo !== "beliche"){
      
        $posicao = null;
    }

  
    try{

        $sqlQuarto = "SELECT capacidade FROM quarto WHERE id = ?";
        $stmtQuarto = $pdo->prepare($sqlQuarto);
        $stmtQuarto->execute([$id_quarto]);
        $quarto = $stmtQuarto->fetch();

        if(!$quarto){
          
            http_response_code(400);
            echo json_encode(["mensagem" => "Quarto nao encontrado"]);
            exit;
        }

        $sqlTotal = "SELECT COUNT(*) AS total FROM cama WHERE id_quarto = ? AND id <> ?";
        $stmtTotal = $pdo->prepare($sqlTotal);
        $stmtTotal->execute([$id_quarto, $id]);
        $total = $stmtTotal->fetch();

        if($total["total"] >= $quarto["capacidade"]){
          
            http_response_code(400);
            echo json_encode(["mensagem" => "O quarto ja atingiu o limite de {$quarto['capacidade']} camas"]);
            exit;
        }
      
        $sql = "UPDATE cama SET id_quarto = ?, tipo = ?, posicao = ?, localizacao = ?, status = ? WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_quarto, $tipo, $posicao, $localizacao, $status, $id]);

        echo json_encode(["mensagem" => "Cama atualizada"]);
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao atualizar cama (verifique se o id_quarto existe)"]);
    }
}

  
?>
