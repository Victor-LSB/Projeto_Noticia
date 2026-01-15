<?php
session_start();
require 'conexao.php';

if(!isset($_SESSION['id'])) {
    Header("Location: login.php");
}

$idUsuario = $_SESSION['id'];
$tipoUsuario = $_SESSION['tipo'] ?? 'leitor';
$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$idNoticia = $_GET['id'];

    $sql = "SELECT * FROM noticias WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$idNoticia]);
    $noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
    header("Location: index.php");
    exit;
}

if($tipoUsuario != 'admin' && $noticia['autor_id'] != $idUsuario ) {
    echo "<script>
        alert('Ação Negada: Você não tem permissão para editar esta notícia.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

if($_SERVER['REQUEST_METHOD'] == "POST") {

    $id = $_GET['id'];
    $titulo = $_POST['titulo'];
    $subtitulo = $_POST['subtitulo'];
    $conteudo = $_POST['conteudo'];
    $categoriaId = $_POST['categoriaId'];
    $imagemCapa = $_POST['imagemCapa'];

    $sql = "UPDATE noticias SET titulo=?, subtitulo=?, conteudo=?, categoria_id=?, imagem_capa=? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $subtitulo, $conteudo, $categoriaId, $imagemCapa, $id]);
    Header("Location: index.php");
    exit;
    } 



?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia</title>
</head>
<body>
    <h1>Editar Notícia</h1>
    
    <form action="" method="POST">
        
        <input type="text" name="titulo" placeholder="Titulo" 
               value="<?= htmlspecialchars($noticia['titulo']) ?>" required><br><br>

        <input type="text" name="subtitulo" placeholder="Subtitulo" 
               value="<?= htmlspecialchars($noticia['subtitulo']) ?>" required><br><br> 

        <label>Categoria: </label>
        <select name="categoriaId" id="categoriaId" required>
            <option value="">Selecione...</option>
            <?php foreach ($categorias as $cat): ?>
                
                <?php 
                    $selected = ($cat['id'] == $noticia['categoria_id']) ? 'selected' : ''; 
                ?>

                <option value="<?= $cat['id'] ?>" <?= $selected ?>>
                    <?= htmlspecialchars($cat['nome']) ?>
                </option>

            <?php endforeach; ?>
        </select>
        <br><br>

        <textarea name="conteudo" id="conteudo" placeholder="Conteudo" rows="10" cols="50" required><?= htmlspecialchars($noticia['conteudo']) ?></textarea>
        <br><br>

        <input type="text" name="imagemCapa" placeholder="URL da Capa" 
               value="<?= htmlspecialchars($noticia['imagem_capa'] ?? '') ?>" style=" display: none;"><br><br>

        <input type="submit" value="Salvar Alterações">

    </form>
    
    <br>
    <button onclick="window.location.href='index.php'">Cancelar e Voltar</button>
</body>
</html>