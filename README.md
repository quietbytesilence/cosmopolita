# Cosmopolita

Sistema de triagem de pacientes da **Clínica Vida** — uma aplicação web para cadastro e acompanhamento de pacientes, desenvolvida para uso em clínica-escola universitária.

## Funcionalidades

- **Cadastro de pacientes** com dados sociodemográficos completos (nome, CPF, data de nascimento, sexo, raça, estado civil, escolaridade, renda, ocupação, profissão, telefone, endereço)
- **Registro de condições pré-existentes** entre um catálogo de doenças cadastradas
- **Painel administrativo** com listagem, busca e filtro de todos os pacientes
- **Visualização individual** dos dados completos de cada paciente
- **Cadastro de alunos** que realizam as triagens
- **Registro de triagens** com medições clínicas (peso, altura, pressão arterial)

## Tecnologias

| Camada | Tecnologia |
|--------|------------|
| Backend | PHP 8.2 (puro, sem framework) |
| Banco de dados | SQLite 3 (via PDO) |
| Frontend | HTML5 + CSS3 + JavaScript vanilla |
| Infraestrutura | Docker (Apache 2 com `mod_rewrite`) |

## Estrutura do projeto

```
.
├── Dockerfile                  # Imagem PHP 8.2 + Apache + SQLite
├── docker-compose.yml          # Orquestração do container
├── database/                   # Volume para o banco de dados
├── src/
│   ├── config.php              # Conexão PDO com o banco
│   ├── gerarDB.php             # Script de criação das tabelas e seed
│   ├── index.php               # Página inicial
│   ├── triagem.php             # Ficha de cadastro de paciente
│   ├── data.php                # Painel administrativo (listagem)
│   ├── paciente.php            # Visualização de paciente individual
│   └── banco.db                # Banco de dados SQLite
└── README.md
```

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/)

## Instalação e execução

1. **Clone o repositório:**

   ```bash
   git clone https://github.com/quietbytesilence/cosmopolita.git
   cd cosmopolita
   ```

2. **Suba os containers:**

   ```bash
   docker-compose up -d
   ```

3. **Gere o banco de dados** (primeira execução):

   Acesse no navegador: `http://localhost:9090/gerarDB.php`

4. **Acesse a aplicação:**

   | Página | URL |
   |--------|-----|
   | Triagem (cadastro) | `http://localhost:9090/triagem.php` |
   | Painel administrativo | `http://localhost:9090/data.php` |

## Banco de dados

O banco SQLite (`src/banco.db`) contém 6 tabelas:

| Tabela | Descrição |
|--------|-----------|
| `alunos` | Alunos que realizam triagens |
| `pacientes` | Dados completos dos pacientes |
| `triagens` | Sessões de triagem (aluno + paciente + medições) |
| `doencas` | Catálogo de doenças pré-existentes |
| `triagem_doencas` | Relacionamento muitos-para-muitos entre triagens e doenças |

O script `gerarDB.php` recria toda a estrutura e popula a tabela `doencas` com 12 condições pré-cadastradas (hipertensão, diabetes, asma, etc.).

## Avisos

- O painel administrativo (`data.php`) e a ficha de triagem (`triagem.php`) **não possuem links de navegação entre si** — é necessário acessar cada página diretamente pela URL.
- O link de "Voltar" na página do paciente (`paciente.php`) referencia `admin.php`, que **não existe** — o arquivo correto é `data.php`.
- **Não há sistema de autenticação** implementado — o painel administrativo é publicamente acessível.
- A pasta `database/` está configurada como volume Docker, mas o banco `banco.db` reside em `src/` e é referenciado pelo `config.php` via `__DIR__`.

## Licença

Este projeto é de uso acadêmico.
