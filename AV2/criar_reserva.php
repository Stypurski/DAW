<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id_cliente = $_POST["id_cliente"] ?? "";
    $id_cama = $_POST["id_cama"] ?? "";
    $data_entrada = $_POST["data_entrada"] ?? "";
    $data_saida = $_POST["data_saida"] ?? "";

  
    if($id_cliente === "" || $id_cama === "" || $data_entrada === "" || $data_saida === ""){
      
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "Preencha todos os campos obrigatorios"]);
      
        exit;
    }

  
    if($data_saida <= $data_entrada){
      
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "A data de saida deve ser posterior a data de entrada"]);
      
        exit;
    }
  

    try{
      
        $pdo->beginTransaction();

        $sqlCheck = "SELECT status FROM cama WHERE id = ? FOR UPDATE";
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->execute([$id_cama]);
        $cama = $stmtCheck->fetch();
      

        if(!$cama || $cama["status"] !== "disponivel"){
          
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(["sucesso" => false, "mensagem" => "Esta cama nao está disponivel"]);
          
            exit;
        }

      
        $sql = "INSERT INTO reserva (id_cliente, id_cama, data_entrada, data_saida, status) VALUES (?, ?, ?, ?, 'ativa')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_cliente, $id_cama, $data_entrada, $data_saida]);

        $sqlCama = "UPDATE cama SET status = 'ocupada' WHERE id = ?";
        $stmtCama = $pdo->prepare($sqlCama);
        $stmtCama->execute([$id_cama]);

        $pdo->commit();

      
        echo json_encode(["sucesso" => true, "mensagem" => "SUCESSO ao cadastrar reserva"]);
      
    }catch(PDOException $e){
      
        if($pdo->inTransaction()){
          
            $pdo->rollBack();
        }
       
        http_response_code(400);
        echo json_encode(["sucesso" => false, "mensagem" => "ERRO ao cadastrar reserva"]);
    }
}

  
?>
