# 📐 Arquitetura do Sistema e Plano de Evolução Futura

**Projeto:** Glees-commerce & Core Application System  
**Autor / Desenvolvedor:** Gabriel Prattes  
**GitHub:** [GPrattes](https://github.com/GPrattes)  
**LinkedIn:** [gabriel-prattes](https://linkedin.com/in/gabriel-prattes/)  
**Versão Atual:** 1.0.0 (Arquitetura em Camadas / Monólito Modular)  
**Licença:** [MIT License](LICENSE)  

---

## 🏛️ 1. Arquitetura Atual (Versão 1.0.0)

O sistema foi desenvolvido utilizando o padrão de **Arquitetura em Camadas Desacopladas**, priorizando simplicidade, manutenibilidade, alta performance e segurança contra vulnerabilidades comuns da web (SQL Injection e XSS).

### 📂 Estrutura de Camadas

```text
carrinho/
├── actions/      # Camada de Controle e Regras de Negócio (Controllers/Actions)
├── assets/       # Camada de Recursos Estáticos (CSS3, Imagens, Design System)
├── config/       # Camada de Conexão e Infraestrutura de Banco de Dados (PDO)
├── database/     # Camada de Persistência SQL (Schemas e Triggers)
├── views/        # Camada de Apresentação e Interface com o Usuário (UI/UX)
├── index.php     # Ponto de Entrada / Roteador Inicial
└── README.md     # Documentação do Projeto
```

### 🔁 Fluxo de Dados Atual

```mermaid
graph TD
    Client[📱/💻 Navegador do Usuário] -->|HTTP Request| Views[🖼️ Views Layer / Front-end]
    Views -->|Renderiza Estilos| CSS[🎨 Assets / CSS3 Design System]
    Views -->|Ações POST/GET| Actions[⚙️ Actions / Controllers Layer]
    Actions -->|PDO Prepared Statements| Config[🔌 Config Layer / PDO Engine]
    Config -->|Instruções SQL| MySQL[(🗄️ MySQL Database / carrinho_db)]
    Actions -->|Manipulação de Estado| Session[🔑 PHP Session Engine]
```

### 🛡️ Práticas de Segurança Implementadas
- **Proteção contra SQL Injection:** Uso exclusivo de *PDO Prepared Statements* com parâmetros nomeados (`:id`, `:nome`).
- **Proteção contra XSS (Cross-Site Scripting):** Sanitização de todas as saídas no HTML utilizando `htmlspecialchars()`.
- **Gerenciamento de Estado Seguro:** Utilização do mecanismo nativo de *PHP Sessions* no servidor para isolar os itens de cada cliente.

---

## 🚀 2. Plano de Evolução e Escalabilidade Futura (Roadmap Técnico)

Para transformar o **Glees-commerce** em uma plataforma *Enterprise* capaz de suportar milhões de requisições concorrentes, foi traçado o seguinte mapa de evolução arquitetural:

```mermaid
graph LR
    Fase1[Fase 1: API RESTful & JWT] --> Fase2[Fase 2: Event-Driven & AWS SQS/SNS]
    Fase2 --> Fase3[Fase 3: Docker, K8s & CI/CD]
    Fase3 --> Fase4[Fase 4: Cache Redis & IA Recomendação]
```

---

### 🔹 Fase 1: Desacoplamento Total e API RESTful (v2.0)
- **Separação Front-end / Back-end:** Migração da camada de *Views* para um *Single Page Application* (SPA) moderno em **React.js** ou **Next.js**.
- **API RESTful em PHP:** Reestruturação do back-end para fornecer rotas JSON padronizadas (Slim Framework / Laravel API).
- **Autenticação Segura:** Autenticação baseada em **JWT (JSON Web Tokens)** e suporte a OAuth2 (Login com Google/GitHub).

---

### 🔹 Fase 2: Arquitetura Orientada a Eventos em Nuvem (Event-Driven / v3.0)
- **Integração AWS SQS + SNS (Padrão Fan-out):**
  - Quando um pedido é finalizado, um evento `OrderPlaced` é publicado no **Amazon SNS**.
  - O SNS distribui o evento assincronamente para três filas no **Amazon SQS**:
    1. **Fila de Estoque:** Atualiza a quantidade do produto no banco.
    2. **Fila de Faturamento:** Gera a nota fiscal e processa o pagamento.
    3. **Fila de Notificações:** Envia e-mail e notificação push para o cliente.
- **Vantagem:** Tolerância a falhas (*Dead Letter Queues*) e desacoplamento total entre os microsserviços.

---

### 🔹 Fase 3: Containerização, Orquestração e CI/CD Avançado (v4.0)
- **Containerização:** Empacotamento de toda a infraestrutura com **Docker** e **Docker Compose** (Serviços: `php-fpm`, `nginx`, `mysql`, `redis`).
- **Orquestração em Nuvem:** Implantação em **Kubernetes (EKS/GKE)** com auto-scaling automático (*HPA - Horizontal Pod Autoscaler*) baseado no uso de CPU/Memória.
- **Pipeline CI/CD Robusta:** Testes automatizados com **PHPUnit**, análise estática de código com **PHPStan** e deploy automático (*GitOps / ArgoCD*).

---

### 🔹 Fase 4: Caching Distribuído e Inteligência Artificial (v5.0)
- **Cache em Memória (Redis):** Armazenamento em cache do catálogo de produtos e dados da sessão no **Redis**, reduzindo o tempo de resposta das consultas para **< 10ms**.
- **Motor de Recomendação com IA:** Algoritmo de *Machine Learning* integrado para sugerir produtos personalizados aos clientes com base no histórico de navegação e compras.

---

## 📜 3. Licença de Uso

Este projeto está licenciado sob a **Licença MIT** (MIT License). Você pode reutilizar, modificar e distribuir este código livremente para fins acadêmicos, pessoais ou comerciais, mantendo os devidos créditos de autoria ao desenvolvedor **Gabriel Prattes**.
