<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $numero = trim($_POST["numero"] ?? "");
    $capacidade = (int)($_POST["capacidade"] ?? 0);
    $banheiro = trim($_POST["banheiro"] ?? "sim");
    $sol = trim($_POST["sol"] ?? "manha");
    $valor_diaria = $_POST["valor_diaria"] ?? "";
    $descricao = trim($_POST["descricao"] ?? "");

    if($numero === "" || $capacidade === 0 || $banheiro === "" || $sol === "" || $valor_diaria === ""){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Preencha os campos obrigatorios"]);
      
        exit;
    }

    if($capacidade !== 4 && $capacidade !== 8 && $capacidade !== 12){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "O quarto deve ter 4, 8 ou 12 camas"]);
      
        exit;
    }

    $banheiroEsperado = $capacidade === 8 ? "nao" : "sim";

    if($banheiro !== $banheiroEsperado){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Quartos com 4 ou 12 camas tem banheiro e com 8 camas nao tem"]);
      
        exit;
    }

    if(!is_numeric($valor_diaria) || $valor_diaria < 0){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe um valor de diaria valido"]);
      
        exit;
    }

  
    try{
      
        $sql = "INSERT INTO quarto (numero, capacidade, banheiro, sol, valor_diaria, descricao) VALUES (?, ?, ?, ?, ?, ?)";
      
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$numero, $capacidade, $banheiro, $sol, $valor_diaria, $descricao]);

        echo json_encode(["mensagem" => "Quarto cadastrado"]);
      
    }catch(PDOException $e){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao cadastrar quarto"]);
    }
}

  
?>
