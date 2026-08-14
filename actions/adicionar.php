<?php
session_start();

if (isset($_GET['id'])) {
    $produto_id = (int)$_GET['id'];
    $qtd = isset($_GET['qtd']) ? (int)$_GET['qtd'] : 1;

    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }

    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id] += $qtd;
    } else {
        $_SESSION['carrinho'][$produto_id] = $qtd;
    }
}

header("Location: ../views/carrinho.php");
exit;
?>
