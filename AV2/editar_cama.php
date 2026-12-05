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
      
        $sql = "UPDATE cama SET id_quarto = ?, tipo = ?, posicao = ?, localizacao = ?, status = ? WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_quarto, $tipo, $posicao, $localizacao, $status, $id]);

        echo json_encode(["mensagem" => "Cama atualizada"]);
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Erro ao atualizar cama (verifique se o id_quarto existe)"]);
    }
}

  
?>
