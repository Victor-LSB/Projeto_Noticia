<?php

session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    require 'conexao.php';

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $verify_email = "SELECT * FROM usuarios WHERE email = ?";
    $stmt_verify = $pdo->prepare($verify_email);
    $stmt_verify->execute([$email]);
    $verify = $stmt_verify->fetchAll(PDO::FETCH_ASSOC);

        if($verify){
            echo "<script>alert('Esse email já existe');</script>";
            echo "Esse email ja existe";
        } else {
            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senha]);
        header("Location: login.php");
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
        <input type="text" id="nome" name="nome" placeholder="Nome"><br><br>
        <input type="email" id="email" name="email" placeholder="Email"><br><br>
        <input type="password" id="senha" name="senha" placeholder="Senha">
        <input type="submit">
    </form>
    <p>Ja possui conta?</p>
    <button onclick="window.location.href='login.php'">Login</button>
</body>
</html>