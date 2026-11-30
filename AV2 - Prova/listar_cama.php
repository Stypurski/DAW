<?php


header('Content-Type: application/json; charset=utf-8');
require_once "conexao.php";


$stmt = $pdo->query("SELECT * FROM perguntas ORDER BY id ASC");
$resultados = $stmt->fetchAll();

$lista = [];


foreach($resultados as $row){
  
    $opts = [];
  
    $lista[] = [
      
        "numero" => (int)$row["id"],
        "status" => $row["status"],
    ];
  
}

echo json_encode($lista);
?>
