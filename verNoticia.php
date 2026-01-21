<?php 
session_start();
require 'conexao.php';


$idNoticia = $_GET['id'];
$userId = $_SESSION['id'];

$sql = "SELECT n.*, c.nome as nome_categoria, u.nome as nome_autor
        FROM noticias n 
        LEFT JOIN categorias c ON n.categoria_id = c.id
        LEFT JOIN usuarios u on n.autor_id = u.id
        WHERE n.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$idNoticia]);
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$noticia) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> <?= $noticia['titulo'] ?></h1>
    <div class="noticiaConteudo">
        <h3> <?= $noticia['subtitulo'] ?></h3>
        <h6> Por <?= $noticia['nome_autor']?></h6>
        <h6> <?= $dataFormatada = date('d/m/Y', strtotime($noticia['data_publicacao'])); ?></h6>
        <img src="<?= $noticia['imagem_capa']?>" alt="">
        <h4> <?= $noticia['conteudo']?></h4>
    </div>
    <button onclick="window.location.href='index.php'">Voltar</button>
</body>
</html>