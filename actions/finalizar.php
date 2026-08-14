<?php
session_start();

if (!empty($_SESSION['carrinho'])) {
    // Guarda o número do pedido simulado na sessão
    $_SESSION['ultimo_pedido'] = [
        'id' => rand(10000, 99999),
        'data' => date('d/m/Y H:i:s'),
        'itens' => count($_SESSION['carrinho'])
    ];
    // Esvazia o carrinho após finalizar
    unset($_SESSION['carrinho']);
}

header("Location: ../views/sucesso.php");
exit;
?>
