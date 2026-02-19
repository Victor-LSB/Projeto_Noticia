<?php
    session_start();
    require 'database.php';
    require 'noticias.php';

    if(!isset($_SESSION['id'])){
        Header("Location: login.php");
        exit;
    }
    

    $tipoUsuario = $_SESSION['tipo'];

    if($tipoUsuario != 'admin') {
    echo "<script>
        alert('Ação Negada: Você não tem permissão para cadastrar novas noticias');
        window.location.href = 'index.php';
    </script>";
    exit;
    }


    //selecao categorias
    $database = new Database();
    $pdo = $database->conectar();
    $sqlCat = "SELECT * FROM categorias";
    $stmtCat = $pdo->query($sqlCat);
    $stmtCat->execute();
    $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);   

    

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        try {
            $caminhoImagem = null;
            if(isset($_FILES['imagemCapa']) && $_FILES['imagemCapa']['error'] == 0) {
                $pastaDestino = 'uploads/';
                
                if (!is_dir($pastaDestino)){
                    mkdir($pastaDestino, 0777, true);
                }

                $extensao = pathinfo($_FILES['imagemCapa']['name'], PATHINFO_EXTENSION);
                $novoNome = uniqid() . "." . $extensao;

                $caminhoFinal = $pastaDestino . $novoNome;

                if(move_uploaded_file($_FILES['imagemCapa']['tmp_name'], $caminhoFinal)) {
                    $caminhoImagem = $caminhoFinal;
                }
            }
        


            $noticia = new noticias( 
                $_SESSION['id'], 
                $_POST['categoriaId'],
                null,
                $_POST['titulo'], 
                $_POST['subtitulo'], 
                $_POST['conteudo'], 
                $caminhoImagem,
                date('Y-m-d')

            );
            if($noticia->inserir($pdo)){
            echo "<script>
                alert('Notícia cadastrada com sucesso!');
                window.location.href = 'index.php';
            </script>";
            } 
        } catch (Exception $e) {
                echo "<script>
                    alert('Erro: " . $e->getMessage() . "');
                </script>";
      
        
            }
    }

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Notícia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Cadastrar Nova Notícia</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Digite o título principal" required>
                            </div>

                            <div class="mb-3">
                                <label for="subtitulo" class="form-label">Subtítulo</label>
                                <input type="text" class="form-control" id="subtitulo" name="subtitulo" placeholder="Uma breve descrição">
                            </div>

                            <div class="mb-3">
                                <label for="categoriaId" class="form-label">Categoria</label>
                                <select name="categoriaId" id="categoriaId" class="form-select" required>
                                    <option value="">Selecione uma categoria...</option>
                                    <?php foreach ($categorias as $cat):  ?>
                                        <option value="<?= $cat['id']?>">
                                            <?= htmlspecialchars($cat['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="conteudo" class="form-label">Conteúdo da Notícia</label>
                                <textarea class="form-control" name="conteudo" id="conteudo" rows="8" placeholder="Escreva o conteúdo aqui..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="imagemCapa" class="form-label">Imagem de Capa</label>
                                <input class="form-control" type="file" id="imagemCapa" name="imagemCapa">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="postar" id="postar" class="btn btn-success btn-lg">Publicar Notícia</button>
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