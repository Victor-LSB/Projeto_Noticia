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

    $caminhoImagem = $noticia['imagem_capa'];

    if (isset($_FILES['imagemCapa']) && $_FILES['imagemCapa']['error'] == 0) {
        $pastaDestino = "uploads/";
        if(!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0777, true);
        }

    $extensao = pathinfo($_FILES['imagemCapa']['name'], PATHINFO_EXTENSION);
    $novoNome = uniqid() . "." . $extensao;
    $caminhoFinal = $pastaDestino . $novoNome;

    if(move_uploaded_file($_FILES['imagemCapa']['tmp_name'], $caminhoFinal)) {
        $caminhoImagem = $caminhoFinal;
    }
}


    $sql = "UPDATE noticias SET titulo=?, subtitulo=?, conteudo=?, categoria_id=?, imagem_capa=? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $subtitulo, $conteudo, $categoriaId, $caminhoImagem, $id]);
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Editar Notícia</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" name="titulo" placeholder="Titulo" 
                                    value="<?= htmlspecialchars($noticia['titulo']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="subtitulo" class="form-label">Subtítulo</label>
                                <input type="text" class="form-control" name="subtitulo" placeholder="Subtitulo" 
                                    value="<?= htmlspecialchars($noticia['subtitulo']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="categoriaId" class="form-label">Categoria</label>
                                <select name="categoriaId" id="categoriaId" class="form-select" required>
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
                            </div>

                            <div class="mb-3">
                                <label for="conteudo" class="form-label">Conteúdo</label>
                                <textarea class="form-control" name="conteudo" id="conteudo" placeholder="Conteudo" rows="10" required><?= htmlspecialchars($noticia['conteudo']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Imagem de Capa</label>
                                <?php if($noticia['imagem_capa']): ?>
                                    <div class="mb-2">
                                        <img src="<?= htmlspecialchars($noticia['imagem_capa']) ?>" alt="Imagem atual" style="height: 100px; border-radius: 4px;">
                                        <small class="text-muted d-block">Imagem atual</small>
                                    </div>
                                <?php endif; ?>
                                <input class="form-control" type="file" name="imagemCapa">
                                <div class="form-text">Deixe em branco para manter a imagem atual.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <input type="submit" class="btn btn-warning btn-lg" value="Salvar Alterações">
                                <a href="index.php" class="btn btn-outline-secondary">Cancelar e Voltar</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>