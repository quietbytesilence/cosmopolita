# 🧱 Arquitetura Técnica

## Stack tecnológica

| Camada | Tecnologia | Versão |
|--------|------------|--------|
| **Linguagem** | PHP | 8.2 |
| **Banco de dados** | SQLite 3 | — |
| **Servidor web** | Apache 2 (mod_rewrite) | 2.4 |
| **Frontend** | HTML5 + CSS3 + JavaScript | — |
| **Containerização** | Docker + Docker Compose | — |
| **ORM/DBAL** | PDO (PHP Data Objects) | — |

**Destaques:**
- ✅ **Zero dependências externas** — sem Composer, sem npm, sem frameworks
- ✅ **Portátil** — roda em qualquer lugar com Docker
- ✅ **Simples** — 5 arquivos PHP, ~500 linhas de CSS inline, ~30 linhas de JS

---

## 📁 Estrutura de diretórios

```
Cosmopolita/
│
├── Dockerfile                 # Imagem PHP 8.2 + Apache + SQLite
├── docker-compose.yml         # Orquestração do serviço
├── .gitignore                 # Arquivos ignorados pelo Git
├── README.md                  # Documentação inicial
│
├── database/                  # Volume Docker para banco de dados
│   └── (vazio)
│
├── src/                       # Código fonte da aplicação
│   ├── config.php             # Conexão PDO (incluído por todos)
│   ├── gerarDB.php            # Schema + seed (setup único)
│   ├── index.php              # Página inicial (placeholder)
│   ├── triagem.php            # Cadastro de paciente
│   ├── data.php               # Painel de listagem
│   ├── paciente.php           # Detalhes do paciente
│   └── banco.db               # Banco SQLite (criado em runtime)
│
└── wiki/                      # Documentação da wiki
    ├── Home.md
    ├── Fluxo-da-Aplicacao.md
    ├── Banco-de-Dados.md
    ├── Guia-de-Instalacao.md
    ├── Paginas.md
    └── Arquitetura.md
```

---

## 🏛️ Padrão arquitetural

### Modelo: PHP Puro (sem framework)

A aplicação segue o padrão **PHP puro procedural**, onde:

- Cada página PHP é uma combinação de **controller** + **template**
- `config.php` atua como **singleton de conexão** (incluído via `require`)
- Templates HTML estão **inline** nos arquivos PHP
- CSS está **inline** no `<head>` de cada página
- JavaScript está **inline** no final do `<body>`

### Fluxo de requisição

```
Navegador
    │
    ▼
Apache (mod_rewrite) ──▶ PHP (index.php / triagem.php / ...)
                                 │
                                 ▼
                            PDO / SQLite
                                 │
                                 ▼
                            HTML + CSS + JS
                                 │
                                 ▼
                            Navegador (renderização)
```

### Decisões de design

| Decisão | Justificativa |
|---------|---------------|
| **SQLite em vez de MySQL** | Simplicidade — sem servidor de banco separado, backup é copiar 1 arquivo |
| **CSS inline** | Cada página é autossuficiente — sem arquivos CSS externos para gerenciar |
| **PDO com prepared statements** | Proteção contra SQL injection (parâmetros posicionais `?`) |
| **Docker** | Portabilidade — mesmo ambiente em qualquer máquina |
| **Bind mount do código** | Desenvolvimento ágil — alterações refletem sem rebuild |

---

## 🔐 Segurança

### Atual

| Aspecto | Status | Descrição |
|---------|--------|-----------|
| SQL Injection | ✅ Mitigado | Todos os parâmetros via prepared statements (`?`) |
| XSS | ✅ Parcial | `htmlspecialchars()` nos campos exibidos |
| CSRF | ❌ Ausente | Não há tokens CSRF nos formulários |
| Autenticação | ❌ Ausente | Painel admin acessível sem login |
| Controle de acesso | ❌ Ausente | Qualquer um pode acessar `gerarDB.php` e recriar o banco |
| Validação de entrada | ⚠️ Mínima | Apenas validação do `id` via `FILTER_VALIDATE_INT` |
| HTTPS | ❌ Ausente | Sem certificado SSL |

### Recomendações

1. Adicionar **autenticação básica** (HTTP Basic Auth ou login simples) no painel admin
2. Implementar **token CSRF** no formulário de triagem
3. Restringir acesso ao `gerarDB.php` (remover ou proteger com senha)
4. Adicionar validação de CPF no backend

---

## ⚡ Performance

### PostgreSQL

- Banco SQLite é eficiente para **baixa concorrência** (1-5 acessos simultâneos)
- Sem índice além da PK (`id`) — consultas por CPF ou nome são **full scan**
- Tamanho máximo teórico: 140 TB (na prática, ideal para até ~100k registros)

### Frontend

- CSS e JS inline = zero requisições externas
- Sem frameworks JS → carregamento instantâneo
- Filtro de busca no lado do cliente (DOM manipulation) — adequado para centenas de registros

---

## 🐛 Bugs conhecidos

| # | Arquivo | Descrição | Gravidade |
|---|---------|-----------|-----------|
| 1 | `triagem.php` | Campo `observacoes` é enviado no POST mas não incluso no `execute()` do INSERT | 🔴 Grave |
| 2 | `triagem.php` | Checkboxes `doencas[]` exibidos no formulário mas ignorados no PHP | 🔴 Grave |
| 3 | `triagem.php` | Tipo `tipo_moradia` e `endereco` nunca são usados | 🟡 Moderado |
| 4 | `data.php` | Arquivo comentado como `admin.php` mas salvo como `data.php` | 🟢 Leve |
| 5 | `paciente.php` | Link "Voltar" aponta para `admin.php` (404) em vez de `data.php` | 🔴 Grave |
| 6 | `paciente.php` | Query de doenças busca na tabela `paciente_doencas` que não existe | 🔴 Grave |
| 7 | Geral | Sem navegação entre páginas (não há menus ou links) | 🟡 Moderado |
| 8 | Geral | `gerarDB.php` publicamente acessível sem restrições | 🔴 Grave |

---

## 🧪 Testes

Atualmente o projeto **não possui testes automatizados**.

### Sugestões para implementação

1. **Testes de banco**: PHPUnit + SQLite in-memory para testar queries
2. **Testes de formulário**: Verificar se `$_POST` é corretamente processado
3. **Testes de validação**: Verificar sanitização de entradas

---

## 🔮 Melhorias futuras

| Área | Sugestão |
|------|----------|
| **Framework** | Migrar para Laravel ou Symfony (ou manter puro com organização MVC) |
| **Frontend** | Adicionar Bootstrap ou Tailwind CSS (ou manter CSS customizado) |
| **Autenticação** | Implementar login com sessões PHP |
| **Relatórios** | Gerar PDFs das triagens |
| **API** | Expor endpoints REST para integração |
| **Backup** | Script automático de backup do `banco.db` |
| **Migrações** | Sistema de migrations versionadas (em vez de `gerarDB.php`) |

---

## 📐 Decisões técnicas

### Por que SQLite?

O SQLite foi escolhido por:
- **Zero configuração** — sem servidor de banco, sem credenciais
- **Portabilidade** — o banco é um único arquivo (`banco.db`)
- **Backup simples** — copiar 1 arquivo
- **Adequado ao volume** — uma clínica-escola não gera milhões de registros

### Por que Docker?

O Docker garante:
- **Ambiente consistente** entre desenvolvimento e produção
- **Sem conflitos** com outras aplicações PHP no mesmo host
- **Setup em 2 comandos** para novos desenvolvedores

### Por que CSS inline?

- **Autossuficiência** — cada página pode ser copiada e aberta independentemente
- **Simplicidade** — sem pipeline de build, sem Sass/LESS, sem bundler
- **Adequado ao escopo** — 5 páginas não justificam uma arquitetura CSS complexa
