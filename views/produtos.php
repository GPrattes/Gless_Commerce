<?php
session_start();
include '../config/conexao.php';

// Busca os produtos cadastrados no Glees-commerce
$stmt = $conn->query("SELECT * FROM produtos ORDER BY id ASC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Quantidade total de itens no carrinho
$total_itens = 0;
if (isset($_SESSION['carrinho'])) {
    $total_itens = array_sum($_SESSION['carrinho']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glees-commerce | Equipamentos de Áudio & Tecnologia Premium</title>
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
                <li><a href="produtos.php" class="active">Início</a></li>
                <li><a href="#products">Produtos</a></li>
                <li><a href="#categories">Categorias</a></li>
                <li><a href="#features">Garantias</a></li>
            </ul>

            <div class="nav-right-actions">
                <a href="carrinho.php" class="cart-icon-btn" title="Ver Meu Carrinho">
                    🛒
                    <?php if ($total_itens > 0): ?>
                        <span class="cart-badge-count"><?php echo $total_itens; ?></span>
                    <?php endif; ?>
                </a>
                <a href="carrinho.php" class="btn-shop-now">
                    Comprar Agora →
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION BANNER -->
    <section class="hero-section">
        <div class="hero-banner">
            <div class="hero-content">
                <span class="hero-tag">EQUIPAMENTOS DE ÁUDIO & TECNOLOGIA PREMIUM</span>
                <h1 class="hero-title">O Som Que <br><span>Move Você.</span></h1>
                <p class="hero-subtitle">Experimente o equilíbrio perfeito entre qualidade, conforto e estilo com nossos equipamentos de áudio de última geração.</p>
                
                <div class="hero-cta-group">
                    <a href="carrinho.php" class="btn-shop-now" style="padding: 14px 34px; font-size: 1rem;">
                        Comprar Agora →
                    </a>
                    <a href="#products" class="btn-secondary-dark">
                        Explorar Mais
                    </a>
                </div>

                <div class="hero-specs-row">
                    <div class="spec-item">
                        <div class="spec-icon">🔊</div>
                        <div class="spec-text">
                            <strong>Som Hi-Fi</strong>
                            <span>Cristalino</span>
                        </div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-icon">📶</div>
                        <div class="spec-text">
                            <strong>Bluetooth 5.3</strong>
                            <span>Rápido & Estável</span>
                        </div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-icon">🔋</div>
                        <div class="spec-text">
                            <strong>Bateria Duradoura</strong>
                            <span>Dia Todo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-image-container">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop" alt="Headphone Premium Glees" class="hero-img">
            </div>
        </div>
    </section>

    <!-- PRODUTOS DESTAQUE -->
    <section class="section-container" id="products">
        <div class="section-header">
            <h2 class="section-title">Destaques Para Você</h2>
            <a href="carrinho.php" class="section-link">Ver Todos os Produtos →</a>
        </div>

        <div class="products-grid">
            <?php foreach ($produtos as $produto): ?>
                <div class="product-card">
                    <div class="card-top-bar">
                        <span class="badge-tag" style="background-color: <?php echo htmlspecialchars($produto['badge_color']); ?>;">
                            <?php echo htmlspecialchars($produto['badge']); ?>
                        </span>
                        <button class="wishlist-btn" title="Adicionar aos favoritos">♡</button>
                    </div>

                    <div class="product-img-box">
                        <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop';">
                    </div>

                    <span class="product-category-text"><?php echo htmlspecialchars($produto['categoria']); ?></span>
                    <h3 class="product-name"><?php echo htmlspecialchars($produto['nome']); ?></h3>

                    <div class="rating-row">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(<?php echo $produto['avaliacoes']; ?>)</span>
                    </div>

                    <div class="card-bottom-row">
                        <span class="product-price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                        <a href="../actions/adicionar.php?id=<?php echo $produto['id']; ?>" class="add-cart-circle-btn" title="Adicionar ao Carrinho">
                            🛒
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- COMPRE POR CATEGORIA -->
    <section class="section-container" id="categories">
        <div class="section-header">
            <h2 class="section-title">Compre Por Categoria</h2>
        </div>

        <div class="categories-grid">
            <div class="category-card cat-purple">
                <div class="category-info">
                    <h4>Caixas de Som</h4>
                    <p>Som potente para todos os momentos.</p>
                    <a href="#products" class="category-btn">Comprar Agora →</a>
                </div>
                <img src="https://images.unsplash.com/photo-1545454675-3531b543be5d?w=300&auto=format&fit=crop" alt="Caixas de Som" class="category-img">
            </div>

            <div class="category-card cat-blue">
                <div class="category-info">
                    <h4>Acessórios</h4>
                    <p>Acessórios essenciais para seus dispositivos.</p>
                    <a href="#products" class="category-btn">Comprar Agora →</a>
                </div>
                <img src="https://images.unsplash.com/photo-1622445268465-843d63d03716?w=300&auto=format&fit=crop" alt="Acessórios" class="category-img">
            </div>

            <div class="category-card cat-mint">
                <div class="category-info">
                    <h4>Carregadores Sem Fio</h4>
                    <p>Carregamento rápido. Zero cabos.</p>
                    <a href="#products" class="category-btn">Comprar Agora →</a>
                </div>
                <img src="https://images.unsplash.com/photo-1586816879360-004f5b0c51e3?w=300&auto=format&fit=crop" alt="Carregadores Sem Fio" class="category-img">
            </div>
        </div>
    </section>

    <!-- FAIXA DE GARANTIAS -->
    <div class="features-bar" id="features">
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon-circle">🚚</div>
                <div class="feature-text">
                    <h5>Frete Grátis</h5>
                    <p>Em pedidos acima de R$ 150.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon-circle">📦</div>
                <div class="feature-text">
                    <h5>Devolução Fácil</h5>
                    <p>Devolução simples em 30 dias.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon-circle">🛡️</div>
                <div class="feature-text">
                    <h5>Pagamento Seguro</h5>
                    <p>Checkout 100% seguro.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon-circle">🎧</div>
                <div class="feature-text">
                    <h5>Suporte 24/7</h5>
                    <p>Estamos aqui para ajudar a qualquer hora!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- MARCAS PARCEIRAS -->
    <div class="brand-footer-bar">
        <div class="brand-title">Aprovado por amantes da tecnologia em todo o mundo</div>
        <div class="brand-logos">
            <span>SONY</span>
            <span>BOSE</span>
            <span>JBL</span>
            <span>BEATS</span>
            <span>SENNHEISER</span>
            <span>PHILIPS</span>
        </div>
    </div>

    <!-- RODAPÉ DO DESENVOLVEDOR GABRIEL PRATTES -->
    <footer style="background: #0b0d1e; color: #94a3b8; text-align: center; padding: 24px; border-top: 1px solid var(--border-color);">
        <p style="font-weight: 600; color: white;">&copy; 2026 Glees-commerce — Desenvolvido por <strong>Gabriel Prattes</strong></p>
        <p style="margin-top: 8px; font-size: 0.9rem;">
            🔗 <a href="https://github.com/GPrattes" target="_blank" style="color: #818cf8; text-decoration: none; font-weight: 600; margin-right: 15px;">GitHub: GPrattes</a>
            💼 <a href="https://linkedin.com/in/gabriel-prattes/" target="_blank" style="color: #818cf8; text-decoration: none; font-weight: 600;">LinkedIn: gabriel-prattes</a>
        </p>
    </footer>

</body>
</html>
