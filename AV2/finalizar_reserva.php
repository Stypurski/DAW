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

        $sqlBusca = "SELECT id_cama, data_entrada FROM reserva WHERE id = ? AND status = 'ativa'";
        $stmtBusca = $pdo->prepare($sqlBusca);
        $stmtBusca->execute([$id]);
        $reserva = $stmtBusca->fetch();

        if(!$reserva){
          
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(["mensagem" => "Reserva nao encontrada ou encerrada"]);
          
            exit;
        }

        if($status === "cancelada"){

            $limite = strtotime($reserva["data_entrada"] . " -3 days");

            if(time() > $limite){
              
                $pdo->rollBack();
                http_response_code(400);
                echo json_encode(["mensagem" => "O cancelamento so pode ser feito ate 3 dias antes do inicio do periodo"]);
              
                exit;
            }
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
