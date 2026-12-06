<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $numero = trim($_POST["numero"] ?? "");
    $capacidade = $_POST["capacidade"] ?? "";
    $banheiro = trim($_POST["banheiro"] ?? "sim");
    $sol = trim($_POST["sol"] ?? "manha");
    $descricao = trim($_POST["descricao"] ?? "");

    if($numero === "" || $capacidade === "" || $banheiro === "" || $sol === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha os campos obrigatorios"]);
      
        exit;
    }

  
    try{
      
        $sql = "INSERT INTO quarto (numero, capacidade, banheiro, sol, descricao) VALUES (?, ?, ?, ?, ?)";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$numero, $capacidade, $banheiro, $sol, $descricao]);

        echo json_encode(["mensagem" => "Quarto cadastrado"]);
      
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao cadastrar quarto"]);
    }
}

  
?>
