<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    $data_entrada = $_GET["data_entrada"] ?? "";
    $dias = (int)($_GET["dias"] ?? 0);
    $banheiro = $_GET["banheiro"] ?? "";

  
    if($data_entrada === "" || $dias < 1){
      
        http_response_code(400);
        echo json_encode(["mensagem" => "Informe a data de entrada e a quantidade de dias"]);
      
        exit;
    }
  

    $inicio = $data_entrada . " 12:00:00";
    $fim = date("Y-m-d", strtotime($data_entrada . " +{$dias} days")) . " 12:00:00";

  
    try{
      
        $sql = "SELECT cm.id, cm.id_quarto, cm.tipo, cm.posicao, cm.localizacao, q.numero AS numero_quarto, q.capacidade, q.banheiro, q.sol, q.valor_diaria, q.descricao FROM cama cm
                INNER JOIN quarto q ON cm.id_quarto = q.id
                WHERE cm.id NOT IN (
                    SELECT r.id_cama FROM reserva r
                    WHERE r.status = 'ativa'
                      AND r.data_entrada < ?
                      AND r.data_saida > ?
                )";

        $params = [$fim, $inicio];

      
        if($banheiro === "sim" || $banheiro === "nao"){
          
            $sql .= " AND q.banheiro = ?";
            $params[] = $banheiro;
        }

        $sql .= " ORDER BY q.numero ASC, cm.id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $vagas = $stmt->fetchAll();

        echo json_encode([
                         
            "inicio" => $inicio,
            "fim" => $fim,
            "vagas" => $vagas
        ]);
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao tentar consultar disponibilidade"]);
    }
}

  
?>
