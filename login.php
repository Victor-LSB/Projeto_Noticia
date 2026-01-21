<?php
 session_start();
 if($_SERVER["REQUEST_METHOD"] == "POST"){
    require 'conexao.php';

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])){
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];

        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Email ou Senha incorretas');</script>";
    }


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
        <input type="email" id="email" name="email" placeholder="Email">Email<br>
        <input type="password" id="senha" name="senha" placeholder="Senha">Senha<br>
        <input type="submit">
    </form>
    <p>Ainda não é cadastrado?</p>
    <button onclick="window.location.href='registro.php'">Registrar-se</button>
</body>
</html>