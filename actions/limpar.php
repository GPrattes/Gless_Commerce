<?php
session_start();
unset($_SESSION['carrinho']);
header("Location: ../views/carrinho.php");
exit;
?>
