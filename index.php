<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['id'])) {
    Header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM noticias";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<div class='noticia-lista'>";
foreach($noticias as $noticia) {
    echo "<div class='noticia-item'>";
        echo "<a href='verNoticia.php?id=" . htmlspecialchars($noticia['id']) . "'>" . htmlspecialchars($noticia['titulo']) . "</a><br>";
        echo "<span class='meta-info'>" . $noticia['subtitulo'] . "</span><br>";
        echo "<span class='meta-info'>" . $noticia['categoria_id'] . "</span><br>";
        echo "<span class='meta-info'>" . $noticia['data_publicacao'] . "</span><br>";
    echo "</div>";
    echo "<br><br>";
}
echo "</div>";


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button onclick="window.location.href='cadastroNoticias.php'">Cadastrar Noticia</button>
</body>
</html>