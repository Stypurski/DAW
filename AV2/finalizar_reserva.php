<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  
    $id = $_POST["id"] ?? "";
    $status = $_POST["status"] ?? "";
  

    if($id === "" || ($status !== "finalizada" && $status !== "cancelada")){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Dados invalidos"]);
      
        exit;
    }

  
    try{
      
        $pdo->beginTransaction();

        $sqlBusca = "SELECT id_cama FROM reserva WHERE id = ? AND status = 'ativa'";
        $stmtBusca = $pdo->prepare($sqlBusca);
        $stmtBusca->execute([$id]);
        $reserva = $stmtBusca->fetch();

        if(!$reserva){
          
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(["mensagem" => "Reserva nao encontrada ou encerrada"]);
          
            exit;
        }

      
        $sql = "UPDATE reserva SET status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status, $id]);

        $sqlCama = "UPDATE cama SET status = 'disponivel' WHERE id = ?";
        $stmtCama = $pdo->prepare($sqlCama);
        $stmtCama->execute([$reserva["id_cama"]]);

        $pdo->commit();

        $texto = $status === "finalizada" ? "Check-out realizado e cama liberada" : "Reserva cancelada e cama liberada";
        echo json_encode(["mensagem" => $texto]);
      
    }catch(PDOException $e){
      
        if($pdo->inTransaction()){
          
            $pdo->rollBack();
        }
      
        http_response_code(400);
        echo json_encode(["mensagem" => "ERRO ao encerrar reserva"]);
    }
}

  
?>
