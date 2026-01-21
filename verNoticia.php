<?php 
session_start();
require 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$idNoticia = $_GET['id'];
$userId = $_SESSION['id'] ?? null;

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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .news-header {
            margin-bottom: 2rem;
        }
        .news-img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .news-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar simples para navegação -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Portal News</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Voltar para Home</a>
        </div>
    </nav>

    <div class="container bg-white p-5 shadow-sm rounded mb-5" style="max-width: 900px;">
        
        <header class="news-header">
            <span class="badge bg-primary mb-2"><?= htmlspecialchars($noticia['nome_categoria'] ?? 'Geral') ?></span>
            <h1 class="fw-bold display-5 mb-3"><?= htmlspecialchars($noticia['titulo']) ?></h1>
            <h3 class="h4 text-muted fw-normal mb-4"><?= htmlspecialchars($noticia['subtitulo']) ?></h3>
            
            <div class="d-flex align-items-center text-muted border-top border-bottom py-3">
                <div class="small">
                    <strong>Por:</strong> <?= htmlspecialchars($noticia['nome_autor']) ?> <span class="mx-2">|</span>
                    <strong>Data:</strong> <?= date('d/m/Y', strtotime($noticia['data_publicacao'])) ?>
                </div>
            </div>
        </header>

        <?php if(!empty($noticia['imagem_capa'])): ?>
            <img src="<?= htmlspecialchars($noticia['imagem_capa']) ?>" alt="Imagem da Notícia" class="news-img shadow">
        <?php endif; ?>

        <div class="news-content mt-4">
            <?= nl2br(htmlspecialchars($noticia['conteudo'])) ?>
        </div>

        <div class="mt-5 pt-4 border-top">
            <a href="index.php" class="btn btn-secondary">← Voltar para Notícias</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>