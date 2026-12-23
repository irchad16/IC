<?php
// Indica ao navegador que a resposta é JSON
header('Content-Type: application/json; charset=utf-8');

$pdo = new PDO("mysql:dbname=bibliotecaic;host=localhost", "root", "");
$q = trim($_GET['q'] ?? '');

if ($q == '') {
    $sql = "SELECT * FROM livros";
} else {
    $sql = "SELECT * FROM livros WHERE titulo LIKE '%$q%' OR autor LIKE '%$q%'";
}

$resultados = $pdo->query($sql);
$livros = $resultados->fetchAll(PDO::FETCH_ASSOC);

// Converte o array PHP para JSON e envia para o JavaScript
echo json_encode($livros);
?>
