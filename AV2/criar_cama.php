<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id_quarto = $_POST["id_quarto"] ?? "";
    $tipo = trim($_POST["tipo"] ?? "beliche");
    $posicao = trim($_POST["posicao"] ?? "baixo");
    $localizacao = trim($_POST["localizacao"] ?? "canto quarto");
    $status = trim($_POST["status"] ?? "disponivel");
  

    if($id_quarto === "" || $tipo === "" || $localizacao === "" || $status === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha todos os campos"]);
        exit;
    }

    if($tipo !== "beliche"){
      
        $posicao = null;
    }

    try{
      
        $sql = "INSERT INTO cama (id_quarto, tipo, posicao, localizacao, status) VALUES (?, ?, ?, ?, ?)";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_quarto, $tipo, $posicao, $localizacao, $status]);

        echo json_encode(["mensagem" => "Cama cadastrada"]);
    }catch(PDOException $e){
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao cadastrar cama (verifique se o id_quarto existe)"]);
    }
}

  
?>
