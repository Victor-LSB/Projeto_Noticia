<?php

session_start();
require 'conexao.php';

if (!isset($_SESSION['id'])) {
    Header("Location: login.php ");
    exit;
}

if(!isset($_GET['id'])) {
    Header("Location: index.php");
    exit;
}

$idNoticia = $_GET['id'];
$idUsuario = $_SESSION['id'];
$tipoUsuario = $_SESSION['tipo'] ?? 'leitor';


$sqlBusca = "SELECT autor_id FROM noticias WHERE id = ?";
$stmtBusca = $pdo->prepare($sqlBusca);
$stmtBusca->execute([$idNoticia]);
$noticia = $stmtBusca->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
        echo "<script>
            alert('Erro: Essa notícia não existe.');
            window.location.href = 'index.php';
        </script>";
        exit;
    }

if ($tipoUsuario == 'admin' || $noticia['autor_id'] == $idUsuario) {
    $sqlDelete = "DELETE FROM noticias WHERE id = ?";
    $stmtDelete = $pdo->prepare($sqlDelete);
    $stmtDelete->execute([$idNoticia]);
    header("Location: index.php");
    exit;
} else {
        echo "<script>
            alert('Ação Negada: Você não tem permissão para excluir esta notícia porque não é o autor.');
            window.location.href = 'index.php';
        </script>";
        exit;
    }