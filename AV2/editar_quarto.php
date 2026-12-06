<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";
    $numero = trim($_POST["numero"] ?? "");
    $capacidade = $_POST["capacidade"] ?? "";
    $banheiro = trim($_POST["banheiro"] ?? "");
    $sol = trim($_POST["sol"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if($id === "" || $numero === "" || $capacidade === "" || $banheiro === "" || $sol === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha os campos obrigatorios"]);
        exit;
    }

  
    try{
      
        $sql = "UPDATE quarto SET numero = ?, capacidade = ?, banheiro = ?, sol = ?, descricao = ? WHERE id = ?";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$numero, $capacidade, $banheiro, $sol, $descricao, $id]);

        echo json_encode(["mensagem" => "Quarto atualizado"]);
      
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao atualizar quarto"]);
    }
}

  
?>
