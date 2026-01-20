<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT n.*, c.nome as nome_categoria 
        FROM noticias n 
        LEFT JOIN categorias c ON n.categoria_id = c.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<div class='noticia-lista'>";
foreach($noticias as $noticia) {
    echo "<div class='noticia-item'>";
        if (!empty($noticia['imagem_capa'])){
            echo "<img src='" . htmlspecialchars($noticia['imagem_capa']) . "' alt='Capa' style='max-width: 300px; border-radius: 5px; margin-bottom: 10px;'><br>"; 
        }
        echo "<a href='verNoticia.php?id=" . htmlspecialchars($noticia['id']) . "'><h2>" . htmlspecialchars($noticia['titulo']) . "</h2></a>";
        echo "<p class='meta-info'>" . htmlspecialchars($noticia['subtitulo']) . "</p>";
        $categoria_exibir = $noticia['nome_categoria'] ?? 'Sem Categoria';
        echo "<span class='meta-info'><strong>Categoria:</strong> " . htmlspecialchars($categoria_exibir) . "</span><br>";
        $data = date('d/m/Y', strtotime($noticia['data_publicacao']));
        echo "<span class='meta-info'>Data: " . $data . "</span><br><br>";
        ?>
        <div class="acoes">
            <a href="excluirNoticia.php?id=<?= $noticia['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">
                [Excluir]
            </a>
            &nbsp;
            <a href="editarNoticia.php?id=<?= $noticia['id'] ?>">
                [Editar]
            </a>
        </div>
        <hr> <?php
    echo "</div>";
}
echo "</div>";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Notícias</title>
</head>
<body>
    <br>
    <button onclick="window.location.href='cadastroNoticias.php'">Cadastrar Nova Notícia</button>
    <button onclick="window.location.href='login.php'">Sair</button>
</body>
</html>