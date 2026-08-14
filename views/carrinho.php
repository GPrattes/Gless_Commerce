<?php
session_start();
include '../config/conexao.php';

$itens_carrinho = [];
$total_geral = 0;
$total_itens = 0;

if (!empty($_SESSION['carrinho'])) {
    $total_itens = array_sum($_SESSION['carrinho']);
    
    $ids = implode(',', array_map('intval', array_keys($_SESSION['carrinho'])));
    $stmt = $conn->query("SELECT * FROM produtos WHERE id IN ($ids)");
    $produtos_db = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($produtos_db as $prod) {
        $qtd = $_SESSION['carrinho'][$prod['id']];
        $subtotal = $prod['preco'] * $qtd;
        $total_geral += $subtotal;

        $itens_carrinho[] = [
            'id' => $prod['id'],
            'nome' => $prod['nome'],
            'categoria' => $prod['categoria'],
            'preco' => $prod['preco'],
            'imagem' => $prod['imagem'],
            'quantidade' => $qtd,
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glees-commerce | Seu Carrinho de Compras</title>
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
                <li><a href="produtos.php#products">Produtos</a></li>
            </ul>

            <div class="nav-right-actions">
                <a href="carrinho.php" class="cart-icon-btn" title="Ver Meu Carrinho">
                    🛒
                    <?php if ($total_itens > 0): ?>
                        <span class="cart-badge-count"><?php echo $total_itens; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO DO CARRINHO -->
    <section class="section-container" style="margin-top: 40px;">
        <div class="section-header">
            <h2 class="section-title">Seu Carrinho de Compras</h2>
            <a href="produtos.php" class="btn-secondary-dark" style="color: var(--text-dark); border-color: var(--border-color);">
                ← Continuar Comprando
            </a>
        </div>

        <?php if (empty($itens_carrinho)): ?>
            <div class="cart-wrapper" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 4rem; margin-bottom: 20px;">🛒</div>
                <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Seu carrinho está vazio</h3>
                <p style="color: var(--text-muted); margin-bottom: 24px;">Explore nosso catálogo e adicione os melhores produtos áudio & tech.</p>
                <a href="produtos.php" class="btn-shop-now">Ver Produtos</a>
            </div>
        <?php else: ?>
            <div class="cart-wrapper">
                <table class="cart-table-custom">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens_carrinho as $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-item-info">
                                        <img src="<?php echo htmlspecialchars($item['imagem']); ?>" alt="<?php echo htmlspecialchars($item['nome']); ?>" class="cart-item-img">
                                        <div>
                                            <strong style="font-size: 1.05rem; display: block;"><?php echo htmlspecialchars($item['nome']); ?></strong>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($item['categoria']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><strong>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></strong></td>
                                <td>
                                    <div class="qty-btn-group">
                                        <a href="../actions/atualizar.php?id=<?php echo $item['id']; ?>&acao=diminuir" class="qty-btn">-</a>
                                        <span class="qty-value"><?php echo $item['quantidade']; ?></span>
                                        <a href="../actions/atualizar.php?id=<?php echo $item['id']; ?>&acao=aumentar" class="qty-btn">+</a>
                                    </div>
                                </td>
                                <td><strong style="color: var(--primary-violet);">R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></strong></td>
                                <td>
                                    <a href="../actions/remover.php?id=<?php echo $item['id']; ?>" class="btn-remove-item" onclick="return confirm('Remover este item do carrinho?');">
                                        🗑️ Remover
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-footer-summary">
                    <div>
                        <a href="../actions/limpar.php" class="btn-secondary-dark" style="color: var(--text-dark); border-color: var(--border-color);" onclick="return confirm('Esvaziar todo o carrinho?');">
                            🧹 Esvaziar Carrinho
                        </a>
                    </div>
                    <div style="text-align: right;">
                        <div class="total-amount">
                            Total: <span>R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></span>
                        </div>
                        <div style="margin-top: 16px;">
                            <a href="../actions/finalizar.php" class="btn-shop-now" style="padding: 14px 36px; font-size: 1rem;">
                                ✅ Finalizar Compra
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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
