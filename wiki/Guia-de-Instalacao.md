# 🚀 Guia de Instalação

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/) (versão 20.10+)
- [Docker Compose](https://docs.docker.com/compose/install/) (versão 2.0+)
- Git

Verifique a instalação:

```bash
docker --version
docker compose version
```

---

## 1. Clone o repositório

```bash
git clone https://github.com/quietbytesilence/cosmopolita.git
cd cosmopolita
```

---

## 2. Suba os containers

```bash
docker-compose up -d
```

Isso irá:
- Buildar a imagem Docker a partir do `Dockerfile`
- Iniciar o container `php-apache` na porta `9090`
- Montar os volumes:
  - `./src` em `/var/www/html` (código da aplicação)
  - `./database` em `/var/www/database` (volume para dados)

Verifique se o container está rodando:

```bash
docker compose ps
```

Saída esperada:
```
NAME                    IMAGE               COMMAND              SERVICE         STATUS          PORTS
cosmopolita-php-apache-1   cosmopolita-php-apache   "docker-php-entrypoint…"   php-apache      running         0.0.0.0:9090->80/tcp
```

---

## 3. Gere o banco de dados

Acesse no navegador:

```
http://localhost:9090/gerarDB.php
```

Você verá a mensagem: **"Banco criado com sucesso!"**

Isso cria o arquivo `src/banco.db` com todas as tabelas e dados iniciais.

---

## 4. Acesse a aplicação

| Página | URL | Descrição |
|--------|-----|-----------|
| Cadastro de paciente | [http://localhost:9090/triagem.php](http://localhost:9090/triagem.php) | Formulário de triagem |
| Painel administrativo | [http://localhost:9090/data.php](http://localhost:9090/data.php) | Lista de pacientes |
| Detalhes do paciente | [http://localhost:9090/paciente.php?id=1](http://localhost:9090/paciente.php?id=1) | Visualizar paciente |
| Inicializador do banco | [http://localhost:9090/gerarDB.php](http://localhost:9090/gerarDB.php) | Criar/recriar tabelas |

---

## 5. Parando a aplicação

```bash
docker compose down
```

Para remover também os volumes (dados do banco):

```bash
docker compose down -v
```

---

## 🐳 Estrutura Docker

### `Dockerfile`

```dockerfile
FROM php:8.2-apache
RUN a2enmod rewrite
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite
COPY src/ /var/www/html/
EXPOSE 80
```

**Detalhes:**
- Base: `php:8.2-apache` (Debian Bookworm + Apache 2 + PHP 8.2)
- Extensão: `pdo_sqlite` habilitada
- `mod_rewrite`: ativado para URLs amigáveis (futuro)
- Código copiado para `/var/www/html`

### `docker-compose.yml`

```yaml
services:
  php-apache:
    build: .
    ports:
      - "9090:80"
    volumes:
      - ./src:/var/www/html
      - ./database:/var/www/database
    environment:
      - APACHE_RUN_USER=#1000
```

**Detalhes:**
- Porta: 9090 (host) → 80 (container)
- Volume `./src`: código fonte montado como bind mount (alterações refletidas em tempo real)
- Volume `./database`: diretório separado para o SQLite
- `APACHE_RUN_USER=#1000`: Apache roda como UID 1000 (compatibilidade de permissões)

---

## 🔧 Troubleshooting

### Erro: "could not find driver"

O container não tem a extensão `pdo_sqlite`. Rebuild:

```bash
docker compose build --no-cache
docker compose up -d
```

### Erro: "Unable to open database"

O arquivo `banco.db` não foi criado. Acesse `http://localhost:9090/gerarDB.php` primeiro.

### Porta 9090 já em uso

Altere a porta no `docker-compose.yml`:

```yaml
ports:
  - "9091:80"  # muda a porta do host para 9091
```

### Permissão negada no banco de dados

O Apache precisa de permissão de escrita no diretório do banco:

```bash
docker compose exec php-apache chown www-data:www-data /var/www/html/banco.db
```

---

## 📁 Diretórios e volumes

```
Cosmopolita/
├── src/           → /var/www/html  (código da aplicação)
├── database/      → /var/www/database  (volume separado para DB)
├── Dockerfile
└── docker-compose.yml
```

> **⚠️ Nota:** Apesar do volume `./database:/var/www/database` existir, o `config.php` aponta para `__DIR__ . '/banco.db'`, que resolve para dentro de `/var/www/html/`. O banco fica em `src/`, não em `database/`.
