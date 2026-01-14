<?php
    session_start();
    require 'conexao.php';  

    if(!isset($_SESSION['id'])){
        Header("Location: login.php");
        exit;
    }

    $sqlCat = "SELECT * FROM categorias";
    $stmtCat = $pdo->query($sqlCat);
    $stmtCat->execute();
    $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);   


    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $titulo = $_POST['titulo'];
        $subtitulo = $_POST['subtitulo'];
        $conteudo = $_POST['conteudo'];
        $imagemCapa = $_POST['imagemCapa'];
        $categoriaId = $_POST['categoriaId'];
        $autorId = $_SESSION['id'];


        $sql = "INSERT INTO noticias (autor_id, categoria_id, titulo, subtitulo, conteudo) VALUE (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$autorId, $categoriaId, $titulo, $subtitulo, $conteudo]);
        Header("Location: index.php");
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
    <form action="" method="POST">
        <input type="text" id="titulo" name="titulo" placeholder="Titulo"><br><br>
        <input type="text" id="subtitulo" name="subtitulo" placeholder="Subtitulo"><br><br> 
        <label>Categoria: </label>
            <select name="categoriaId" id="categoriaId" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $cat):  ?>
                    <option value="<?= $cat['id']?>">
                        <?= htmlspecialchars($cat['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
        <textarea name="conteudo" id="conteudo" placeholder="Conteudo"></textarea><br><br>
        <input type="text" id="imagemCapa" name="imagemCapa" placeholder="" style="display: none"><br><br>
        <input type="submit" name="postar" id="postar">

    </form>
    <button onclick="window.location.href='index.php'">Voltar</button>
</body>
</html>