<?php
session_start();

$pedido = isset($_SESSION['ultimo_pedido']) ? $_SESSION['ultimo_pedido'] : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glees-commerce | Pedido Realizado com Sucesso!</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- NAVBAR SUPERIOR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="produtos.php" class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 3v18M8 6v12M4 9v6M16 6v12M20 9v6" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                Glees-<span>commerce</span>
            </a>

            <ul class="nav-links">
                <li><a href="produtos.php">Início</a></li>
            </ul>

            <div class="nav-right-actions">
                <a href="produtos.php" class="btn-shop-now">
                    Comprar Agora →
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO DE SUCESSO -->
    <section class="section-container" style="margin-top: 60px;">
        <div class="cart-wrapper" style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 20px;">🎉</div>
            <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--primary-violet); margin-bottom: 12px;">
                Pedido Realizado com Sucesso!
            </h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; max-width: 500px; margin: 0 auto 30px;">
                Sua compra no <strong>Glees-commerce</strong> foi processada com perfeição.
            </p>

            <?php if ($pedido): ?>
                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 24px; max-width: 420px; margin: 0 auto 36px; text-align: left;">
                    <p style="margin-bottom: 8px;"><strong>Número do Pedido:</strong> #<?php echo $pedido['id']; ?></p>
                    <p style="margin-bottom: 8px;"><strong>Data e Hora:</strong> <?php echo $pedido['data']; ?></p>
                    <p style="margin-bottom: 8px;"><strong>Itens Comprados:</strong> <?php echo $pedido['itens']; ?> item(ns)</p>
                    <p><strong>Status do Pagamento:</strong> <span style="color: var(--accent-teal); font-weight: 700;">Aprovado (Simulação)</span></p>
                </div>
            <?php endif; ?>

            <a href="produtos.php" class="btn-shop-now" style="padding: 14px 36px; font-size: 1rem;">
                🛒 Voltar para a Loja
            </a>
        </div>
    </section>

    <!-- RODAPÉ DO DESENVOLVEDOR GABRIEL PRATTES -->
    <footer style="background: #0b0d1e; color: #94a3b8; text-align: center; padding: 24px; margin-top: 60px; border-top: 1px solid var(--border-color);">
        <p style="font-weight: 600; color: white;">&copy; 2026 Glees-commerce — Desenvolvido por <strong>Gabriel Prattes</strong></p>
        <p style="margin-top: 8px; font-size: 0.9rem;">
            🔗 <a href="https://github.com/GPrattes" target="_blank" style="color: #818cf8; text-decoration: none; font-weight: 600; margin-right: 15px;">GitHub: GPrattes</a>
            💼 <a href="https://linkedin.com/in/gabriel-prattes/" target="_blank" style="color: #818cf8; text-decoration: none; font-weight: 600;">LinkedIn: gabriel-prattes</a>
        </p>
    </footer>

</body>
</html>
