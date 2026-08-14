<?php
session_start();

if (isset($_GET['id']) && isset($_GET['acao'])) {
    $produto_id = (int)$_GET['id'];
    $acao = $_GET['acao'];

    if (isset($_SESSION['carrinho'][$produto_id])) {
        if ($acao === 'aumentar') {
            $_SESSION['carrinho'][$produto_id]++;
        } elseif ($acao === 'diminuir') {
            $_SESSION['carrinho'][$produto_id]--;
            if ($_SESSION['carrinho'][$produto_id] <= 0) {
                unset($_SESSION['carrinho'][$produto_id]);
            }
        }
    }
}

header("Location: ../views/carrinho.php");
exit;
?>
