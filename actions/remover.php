<?php
session_start();

if (isset($_GET['id'])) {
    $produto_id = (int)$_GET['id'];
    if (isset($_SESSION['carrinho'][$produto_id])) {
        unset($_SESSION['carrinho'][$produto_id]);
    }
}

header("Location: ../views/carrinho.php");
exit;
?>
