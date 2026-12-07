<?php

header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


if($_SERVER['REQUEST_METHOD'] === 'GET'){
  
    try{
        $sql = "SELECT r.id, r.data_entrada, r.data_saida, r.dias, r.valor_total,
                       r.cartao_final, r.status,
                       c.nome AS nome_cliente,
                       cm.id AS id_cama, cm.tipo AS tipo_cama, cm.posicao AS posicao_cama,
                       q.numero AS numero_quarto
                FROM reserva r
                INNER JOIN cliente c ON r.id_cliente = c.id
                INNER JOIN cama cm ON r.id_cama = cm.id
                INNER JOIN quarto q ON cm.id_quarto = q.id
                ORDER BY r.id DESC";
      
        $stmt = $pdo->query($sql);
        $reservas = $stmt->fetchAll();

        echo json_encode($reservas);
      
    }catch(PDOException $e){
      
        http_response_code(500);
        echo json_encode(["mensagem" => "ERRO ao listar reservas"]);
    }
}

  
?>
