# 🎧 Glees-commerce - Premium Audio & Tech Gear (Carrinho de Compras PHP)

Sistema completo de **Carrinho de Compras** desenvolvido sob o nome **Glees-commerce**, utilizando **PHP (PDO)**, **MySQL** (`carrinho_db`), **PHP Sessions** e **CSS3 moderno** inspirado no design de alta performance *Crescendo Premium Audio*.

---

## 👨‍💻 Autor / Desenvolvedor

- **Nome:** Gabriel Prattes
- **GitHub:** [GPrattes](https://github.com/GPrattes)
- **LinkedIn:** [gabriel-prattes](https://linkedin.com/in/gabriel-prattes/)

---

<div align="center">
  <img src="assets/gif/demo_gless-commerce_20260814_202951.gif" width="750" alt="Glees-commerce Demo" style="border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
</div>

## 🎨 Características da Interface (Glees-commerce)

- **Header / Navigation:** Logotipo com marca `Glees-commerce`, waveform SVG, contador dinâmico de itens no carrinho em badge flutuante e botão de ação rápido.
- **Hero Banner:** Visual escuro em Navy/Indigo, tipografia gradiente em destaque (*Sound That Moves You.*), badges de especificações técnicas (*Hi-Fi, Bluetooth 5.3, Long Battery*) e botões CTA com sombras.
- **Top Picks For You (Produtos):** Grid de 3 colunas de produtos com badges interativas (`BEST SELLER`, `TRENDING`, `NEW ARRIVAL`, `POPULAR`, `FAST CHARGE`, `GAMER CHOICE`), classificação por estrelas de avaliação (`★★★★★`), preços formatados e botões circulares roxos de adicionar ao carrinho.
- **Shop By Category:** Cards de categorias estilizados em tons suaves (*Speakers*, *Accessories*, *Wireless Chargers*).
- **Features Bar & Brand Footer:** Faixa inferior de garantias (Entrega grátis, Devolução em 30 dias, Pagamento seguro) e marcas parceiras (Sony, Bose, JBL, Beats, Sennheiser, Philips).

---

## 🛍️ Lista de Produtos (Incluindo os 3 Extras Solicitados)

1. **Earbud Y168A** (Audio TWS) — R$ 270,00 `[BEST SELLER]`
2. **Headphones Pro X168A** (Headphones) — R$ 250,00 `[TRENDING]`
3. **Speaker P168A** (Speakers) — R$ 240,00 `[NEW ARRIVAL]`
4. **Smartwatch Watch X** (Wearables) *(Extra 1)* — R$ 450,00 `[POPULAR]`
5. **Wireless Charger Pad** (Acessórios) *(Extra 2)* — R$ 120,00 `[FAST CHARGE]`
6. **Teclado Mecânico RGB Pro** (Gamer) *(Extra 3)* — R$ 380,00 `[GAMER CHOICE]`

---

## 💻 Como Rodar o Projeto

1. Inicie o **Apache** e **MySQL** no XAMPP / WAMP.
2. O script [database/schema.sql](file:///c:/.etec/.php/.atividade/crud/carrinho/database/schema.sql) já criou e populou o banco `carrinho_db` no MySQL local.
3. Acesse no navegador:
   - `http://localhost/crud/carrinho` ou `http://localhost/carrinho`
   - Ou via servidor PHP embutido: `php -S localhost:8000` na pasta `carrinho` e acesse `http://localhost:8000`.

---

## 📸 Roteiro de Testes para Tirar os PRINTS da Atividade

1. **PRINT 1 (Home / Catálogo Glees-commerce):** Print da tela inicial exibindo a Hero Banner, os 6 produtos da seção *"Top Picks For You"* com os badges coloridos.
2. **PRINT 2 (Carrinho Vazio):** Print da página do carrinho sem itens (`views/carrinho.php`).
3. **PRINT 3 (Adicionando Produtos + Contador):** Adicione 2 ou 3 produtos e tire print do catálogo destacando a badge com o contador no topo.
4. **PRINT 4 (Gerenciamento do Carrinho):** Print do carrinho listando os itens com fotos, preços, controles `+` / `-`, subtotais e valor total.
5. **PRINT 5 (Remoção / Limpeza):** Print demonstrando a remoção de um item ou uso do botão *"🧹 Limpar Carrinho"*.
6. **PRINT 6 (Pedido Finalizado):** Print da tela de confirmação (`views/sucesso.php`) com o código do pedido gerado.
