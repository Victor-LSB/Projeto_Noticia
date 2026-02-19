<?php
session_start();
require 'src/database.php';

$sql = "SELECT n.*, c.nome as nome_categoria 
        FROM noticias n 
        LEFT JOIN categorias c ON n.categoria_id = c.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Notícias</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background-color: #f8f9fa;
            padding: 40px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid #e9ecef;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .meta-info {
            font-size: 0.9em;
            color: #6c757d;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Portal News</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(isset($_SESSION['id'])) { ?>
                        <li class="nav-item">
                            <span class="nav-link text-light">Olá, <?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?></span>
                        </li>
                        <?php if($_SESSION['tipo'] == 'admin') { ?>
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm ms-2" href="cadastroNoticias.php">Nova Notícia</a>
                            </li>
                        <?php } ?>
                        <li class="nav-item">
                            <a class="btn btn-danger btn-sm ms-2" href="logout.php">Sair</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="login.php">Entrar</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm ms-2" href="registro.php">Cadastrar-se</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header da Página -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Últimas Notícias</h1>
            <p class="lead text-muted">Fique por dentro de tudo que acontece.</p>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <?php
            if (count($noticias) > 0) {
                foreach($noticias as $noticia) {
                    $imagem = !empty($noticia['imagem_capa']) ? htmlspecialchars($noticia['imagem_capa']) : 'https://via.placeholder.com/300x200?text=Sem+Imagem';
                    $categoria_exibir = $noticia['nome_categoria'] ?? 'Geral';
                    $data = date('d/m/Y', strtotime($noticia['data_publicacao']));
            ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $imagem ?>" class="card-img-top" alt="Capa">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary"><?= htmlspecialchars($categoria_exibir) ?></span>
                                <span class="text-muted small ms-2"><?= $data ?></span>
                            </div>
                            <h5 class="card-title text-dark fw-bold">
                                <a href="verNoticia.php?id=<?= $noticia['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($noticia['titulo']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?= htmlspecialchars($noticia['subtitulo']) ?>
                            </p>
                            <div class="mt-3">
                                <a href="verNoticia.php?id=<?= $noticia['id'] ?>" class="btn btn-outline-primary btn-sm w-100">Ler Mais</a>
                                
                                <?php if(isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'admin') { ?>
                                    <div class="d-flex justify-content-between mt-2">
                                        <a href="editarNoticia.php?id=<?= $noticia['id'] ?>" class="btn btn-sm btn-warning flex-grow-1 me-1">Editar</a>
                                        <a href="excluirNoticia.php?id=<?= $noticia['id'] ?>" class="btn btn-sm btn-danger flex-grow-1 ms-1" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<div class='col-12 text-center'><p class='alert alert-info'>Nenhuma notícia cadastrada no momento.</p></div>";
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Portal News. Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>