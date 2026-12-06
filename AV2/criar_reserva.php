<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id_cliente = $_POST["id_cliente"] ?? "";
    $camas = $_POST["camas"] ?? [];
    $data_entrada = $_POST["data_entrada"] ?? "";
    $dias = (int)($_POST["dias"] ?? 0);
    $cartao_titular = trim($_POST["cartao_titular"] ?? "");
    $cartao_numero = preg_replace('/\D/', '', $_POST["cartao_numero"] ?? "");
    $cartao_validade = trim($_POST["cartao_validade"] ?? "");
    $cartao_cvv = trim($_POST["cartao_cvv"] ?? "");
  

    if($id_cliente === "" || $data_entrada === "" || $dias < 1 || !is_array($camas) || count($camas) === 0){
      
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "Preencha o cliente, periodo e selecione pelo menos uma vaga"]);
      
        exit;
    }

  
    if($cartao_titular === "" || strlen($cartao_numero) < 13 || $cartao_validade === "" || strlen($cartao_cvv) < 3){
      
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "Porfavor preencha corretamente os dados do cartao de credito"]);
      
        exit;
    }
  

    $inicio = $data_entrada . " 12:00:00";
    $fim = date("Y-m-d", strtotime($data_entrada . " +{$dias} days")) . " 12:00:00";
    $cartao_final = substr($cartao_numero, -4);

  
    try{
      
        $pdo->beginTransaction();

        $sqlCheck = "SELECT id FROM reserva
                     WHERE id_cama = ?
                       AND status = 'ativa'
                       AND data_entrada < ?
                       AND data_saida > ?";
      
        $stmtCheck = $pdo->prepare($sqlCheck);

      
        $sqlInsert = "INSERT INTO reserva (id_cliente, id_cama, data_entrada, data_saida, dias, cartao_titular, cartao_final, pagamento_status, status)
                      VALUES (?, ?, ?, ?, ?, ?, ?, 'aprovado', 'ativa')";
        $stmtInsert = $pdo->prepare($sqlInsert);

      
        foreach($camas as $id_cama){
          
            $stmtCheck->execute([$id_cama, $fim, $inicio]);
            if($stmtCheck->fetch()){
              
                $pdo->rollBack();
                http_response_code(400);
                echo json_encode(["sucesso" => false, "mensagem" => "A vaga #{$id_cama} nao esta disponivel para o periodo desejado"]);
              
                exit;
            }

            $stmtInsert->execute([$id_cliente, $id_cama, $inicio, $fim, $dias, $cartao_titular, $cartao_final]);
        }

        $pdo->commit();

        $qtd = count($camas);
        echo json_encode(["sucesso" => true, "mensagem" => "{$qtd} vaga reservada com sucesso"]);
    }catch(PDOException $e){
      
        if($pdo->inTransaction()){
            $pdo->rollBack();
        }
      
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "ERRO ao cadastrar reserva"]);
    }
}

  
?>
