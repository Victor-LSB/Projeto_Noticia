    <?php
        session_start();
        require 'conexao.php';  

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

        $sqlCat = "SELECT * FROM categorias";
        $stmtCat = $pdo->query($sqlCat);
        $stmtCat->execute();
        $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);   

        

        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $titulo = $_POST['titulo'];
            $subtitulo = $_POST['subtitulo'];
            $conteudo = $_POST['conteudo'];
            $imagemCapa = null;
            $categoriaId = $_POST['categoriaId'];
            $autorId = $_SESSION['id'];

            if(isset($_FILES['imagemCapa']) && $_FILES['imagemCapa']['error'] == 0) {
                $pastaDestino = 'uploads/';
            }

            if (!is_dir($pastaDestino)){
                mkdir($pastaDestino, 0777, true);
            }

            $extensao = pathinfo($_FILES['imagemCapa']['name'], PATHINFO_EXTENSION);
            $novoNome = uniqid() . "." . $extensao;

            $caminhoFinal = $pastaDestino . $novoNome;

            if(move_uploaded_file($_FILES['imagemCapa']['tmp_name'], $caminhoFinal)) {
                $caminhoImagem = $caminhoFinal;
            }
            


            $sql = "INSERT INTO noticias (autor_id, categoria_id, titulo, subtitulo, conteudo, imagem_capa) VALUE (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$autorId, $categoriaId, $titulo, $subtitulo, $conteudo, $caminhoImagem]);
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
        <form action="" method="POST" enctype="multipart/form-data">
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
            <input type="file" id="imagemCapa" name="imagemCapa" placeholder=""><br><br>
            <input type="submit" name="postar" id="postar">

        </form>
        <button onclick="window.location.href='index.php'">Voltar</button>
    </body>
    </html>