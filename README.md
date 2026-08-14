<div align="center">

# 🎧 Glees-commerce

### Premium Audio & Tech Gear — Carrinho de Compras em PHP

[![PHP](https://img.shields.io/badge/PHP-8.2-7A86B8?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-carrinho__db-F29111?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/Licença-MIT-22c55e?style=for-the-badge)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Concluído-6366f1?style=for-the-badge)]()

</div>

---

<div align="center">
  <img src="assets/gif/demo_gless-commerce_20260814_202951.gif" width="750" alt="Glees-commerce Demo" style="border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
</div>

---

## 👨‍💻 Sobre o Autor

<table>
  <tr>
    <td><strong>Nome</strong></td>
    <td>Gabriel Prattes</td>
  </tr>
  <tr>
    <td><strong>GitHub</strong></td>
    <td><a href="https://github.com/GPrattes">@GPrattes</a></td>
  </tr>
  <tr>
    <td><strong>LinkedIn</strong></td>
    <td><a href="https://linkedin.com/in/gabriel-prattes/">gabriel-prattes</a></td>
  </tr>
  <tr>
    <td><strong>Instituição</strong></td>
    <td>ETEC — Escola Técnica Estadual</td>
  </tr>
  <tr>
    <td><strong>Licença</strong></td>
    <td><a href="LICENSE">MIT License</a></td>
  </tr>
</table>

---

## 📖 Sobre o Projeto

O **Glees-commerce** é uma aplicação de e-commerce completa e funcional desenvolvida com **PHP puro (PDO)**, **MySQL** e **CSS3 moderno**. O projeto simula uma loja virtual de produtos de **áudio e tecnologia premium**, com gerenciamento completo de carrinho de compras via **PHP Sessions**, integração com banco de dados relacional e um sistema de design escuro e sofisticado inspirado em marcas premium do setor.

> 💡 Este projeto foi desenvolvido como atividade prática das disciplinas de **Desenvolvimento Web com PHP** e **Web Services** da **ETEC**, com ênfase em boas práticas de segurança (PDO Prepared Statements), arquitetura em camadas e UI/UX moderna.

---

## 🏛️ Arquitetura do Sistema

```
carrinho/
├── 📁 actions/             # Camada de Controle / Lógica de Negócio
│   ├── adicionar.php       #   → Adiciona produto à sessão do carrinho
│   ├── atualizar.php       #   → Atualiza quantidade de um item
│   ├── remover.php         #   → Remove um item do carrinho
│   ├── limpar.php          #   → Esvazia o carrinho por completo
│   └── finalizar.php       #   → Registra pedido e redireciona para sucesso
│
├── 📁 assets/              # Camada de Recursos Estáticos
│   ├── css/style.css       #   → Design System Crescendo (dark mode, 3 colunas)
│   └── gif/                #   → Demo GIFs gerados pelo mp4-gif engine
│
├── 📁 config/              # Camada de Infraestrutura
│   └── conexao.php         #   → PDO connection (utf8mb4, error mode exception)
│
├── 📁 database/            # Camada de Persistência
│   └── schema.sql          #   → Schema + seed dos 6 produtos (carrinho_db)
│
├── 📁 views/               # Camada de Apresentação / Interface
│   ├── produtos.php        #   → Catálogo principal (Hero + Grid 3 colunas)
│   ├── carrinho.php        #   → Gestão do carrinho (itens, totais, ações)
│   └── sucesso.php         #   → Confirmação do pedido finalizado
│
├── 📄 index.php            # Ponto de entrada (redirect → views/produtos.php)
├── 📄 ARCHITECTURE.md      # Documentação de arquitetura e plano de evolução
├── 📄 LICENSE              # Licença MIT
└── 📄 .gitignore           # Regras de exclusão do Git
```

---

## 🎨 Design System — Crescendo Premium

O design system foi construído do zero com **CSS3 Vanilla**, sem frameworks externos:

| Token | Valor | Uso |
| :--- | :--- | :--- |
| `--bg-primary` | `#0a0c1b` | Fundo escuro principal |
| `--accent` | `#6366f1` | Violeta — botões, badges, destaques |
| `--accent-blue` | `#3b82f6` | Azul — elementos secundários |
| `--text-primary` | `#f8fafc` | Texto branco |
| `--text-muted` | `#94a3b8` | Texto cinza-azulado |
| `--border-color` | `#1e2035` | Bordas sutis |
| `--card-bg` | `#ffffff` | Cards de produto (contraste claro) |
| **Fonte Principal** | **Inter (Google Fonts)** | Tipografia moderna |
| **Breakpoints** | `1024px / 640px` | Layout responsivo |

### Componentes de Interface

- **Navbar Fixa:** Logo `Glees-commerce` com waveform SVG + badge flutuante do contador do carrinho + botão CTA.
- **Hero Banner:** Fundo gradiente escuro Navy/Indigo, tipografia H1 grande com `gradient text`, badges de especificações técnicas e imagem de produto em destaque.
- **Product Grid:** 3 colunas no desktop → 2 no tablet → 1 no mobile. Cards com badge colorida, estrelas de avaliação, preço formatado e botão circular de adicionar.
- **Category Cards:** 3 cards de categoria com imagem de fundo, sobreposição de cor e botão de CTA.
- **Features Bar:** 4 blocos de garantia com ícone circular, título e descrição.
- **Brand Footer Bar:** Barra de marcas parceiras (Sony, Bose, JBL, Beats, Sennheiser, Philips).

---

## 🛍️ Catálogo de Produtos

| # | Produto | Categoria | Preço | Badge |
| :---: | :--- | :--- | ---: | :--- |
| 1 | **Earbud Y168A** | Audio TWS | R$ 270,00 | 🟣 `BEST SELLER` |
| 2 | **Headphones Pro X168A** | Headphones | R$ 250,00 | 🔵 `TRENDING` |
| 3 | **Speaker P168A** | Speakers | R$ 240,00 | 🟢 `NEW ARRIVAL` |
| 4 | **Smartwatch Watch X** | Wearables | R$ 450,00 | 🟪 `POPULAR` |
| 5 | **Wireless Charger Pad** | Acessórios | R$ 120,00 | 🩷 `FAST CHARGE` |
| 6 | **Teclado Mecânico RGB Pro** | Gamer | R$ 380,00 | 🟡 `GAMER CHOICE` |

---

## 🛡️ Segurança Implementada

| Vulnerabilidade | Proteção Aplicada |
| :--- | :--- |
| **SQL Injection** | PDO Prepared Statements com parâmetros nomeados (`:id`, `:nome`) |
| **XSS (Cross-Site Scripting)** | Sanitização de outputs com `htmlspecialchars()` em todas as views |
| **Session Hijacking** | Sessões PHP nativas no servidor — dados do carrinho nunca expostos no cliente |
| **Codificação de Dados** | Charset `utf8mb4` com `SET NAMES utf8mb4` na conexão PDO |

---

## 🚀 Como Rodar o Projeto

### Pré-requisitos

- ✅ **XAMPP / WAMP** (Apache + MySQL)
- ✅ **PHP 8.0+**
- ✅ **MySQL / MariaDB**

### Passo a Passo

**1. Clone o repositório:**
```bash
git clone https://github.com/GPrattes/Gless_Commerce.git
cd Gless_Commerce
```

**2. Inicie o Apache e o MySQL no XAMPP.**

**3. Crie o banco de dados executando o schema:**
```powershell
# Windows — PowerShell via XAMPP
Get-Content "carrinho\database\schema.sql" | C:\xampp\mysql\bin\mysql.exe -u root
```

**4. Copie os arquivos para o DocumentRoot do XAMPP:**
```powershell
Copy-Item -Path "carrinho\*" -Destination "C:\xampp\htdocs\carrinho\" -Recurse -Force
```

**5. Acesse no navegador:**
```
http://localhost/carrinho
```

**Alternativa — Servidor PHP embutido:**
```bash
cd carrinho
php -S localhost:8000
# Acesse: http://localhost:8000
```

---

## ⚙️ Pipeline CI/CD (GitHub Actions)

O projeto inclui uma esteira automatizada em [`.github/workflows/ci-cd.yml`](.github/workflows/ci-cd.yml) que executa automaticamente em cada `git push`:

```
git push origin main
      │
      ▼
┌─────────────────────────────┐
│  Etapa 1: Lint PHP          │  php -l (verifica erros de sintaxe)
│  Etapa 2: MySQL Schema Test │  Testa criação do carrinho_db
│  Etapa 3: Release ZIP       │  Empacota o projeto em .zip
└─────────────────────────────┘
```

---

## 📸 Roteiro de Testes (Prints da Atividade)

| Print | Tela | O que capturar |
| :---: | :--- | :--- |
| 1️⃣ | **Home / Catálogo** | Hero Banner + 6 produtos com badges coloridas |
| 2️⃣ | **Carrinho Vazio** | Página `views/carrinho.php` sem itens |
| 3️⃣ | **Adicionando Produtos** | Badge de contador no navbar com 2–3 itens |
| 4️⃣ | **Carrinho Preenchido** | Lista de itens com preços, quantidade e total |
| 5️⃣ | **Remoção / Limpeza** | Botão "🧹 Limpar Carrinho" em ação |
| 6️⃣ | **Pedido Finalizado** | Tela `views/sucesso.php` com código do pedido |

---

## 🗺️ Roadmap de Evolução Futura

Consulte o documento de arquitetura completo em [`ARCHITECTURE.md`](ARCHITECTURE.md) para o plano técnico detalhado.

```
v1.0  ✅  PHP Monolítico + MySQL + CSS3 (atual)
v2.0  🔜  API RESTful + JWT + React/Next.js SPA
v3.0  🔜  Event-Driven: AWS SNS + SQS (Fan-out)
v4.0  🔜  Docker + Kubernetes + CI/CD avançado
v5.0  🔜  Cache Redis + Motor de Recomendação com IA
```

---

## 📜 Licença

Este projeto está licenciado sob a **[Licença MIT](LICENSE)**.  
Livre para uso, modificação e distribuição com os devidos créditos ao autor.

```
MIT License © 2026 Gabriel Prattes
```
