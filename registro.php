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
            // echo "Esse email ja existe"; // Comentado para não sujar layout
        } else {
            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senha]);
        header("Location: login.php");
        }   
    }

    

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Portal News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .register-card {
            max-width: 450px;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="card shadow-lg register-card">
        <div class="card-body p-5">
            <h2 class="text-center mb-4 fw-bold">Criar Conta</h2>
            
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="seu@email.com" required>
                </div>

                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="******" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg">Registrar</button>
                </div>
            </form>

            <div class="mt-4 text-center">
                <p class="text-muted mb-2">Já possui conta?</p>
                <a href="login.php" class="btn btn-outline-primary btn-sm">Fazer Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>