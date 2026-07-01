# 🌐 Cosmopolita — Wiki do Projeto

Bem-vindo(a) à wiki do **Cosmopolita**, o sistema de triagem de pacientes da **Clínica Vida**.

---

## 📌 O que é o Cosmopolita?

Uma aplicação web desenvolvida para uma **clínica-escola universitária** que permite:

- Cadastrar pacientes com dados sociodemográficos completos
- Registrar condições de saúde pré-existentes
- Gerenciar alunos que realizam as triagens
- Registrar sessões de triagem com medições clínicas
- Visualizar e buscar pacientes em um painel administrativo

---

## 🧭 Navegação da Wiki

| Página | Conteúdo |
|--------|----------|
| [🏗️ Fluxo da Aplicação](./Fluxo-da-Aplicacao.md) | Diagrama completo do fluxo de navegação, ciclo de vida de uma triagem, e como cada página se conecta |
| [🗄️ Banco de Dados](./Banco-de-Dados.md) | Schema completo das 6 tabelas, relacionamentos, chaves estrangeiras e dados iniciais |
| [🚀 Guia de Instalação](./Guia-de-Instalacao.md) | Pré-requisitos, Docker, primeira execução, geração do banco e troubleshooting |
| [📄 Páginas da Aplicação](./Paginas.md) | Detalhamento técnico de cada página: formulários, queries, parâmetros, comportamentos e bugs conhecidos |
| [🧱 Arquitetura Técnica](./Arquitetura.md) | Stack tecnológica, estrutura de diretórios, padrões de código, decisões de design e limitações |

---

## ⚡ Começo rápido

```bash
git clone https://github.com/quietbytesilence/cosmopolita.git
cd cosmopolita
docker-compose up -d
# Acesse http://localhost:9090/gerarDB.php para criar o banco
# Depois http://localhost:9090/triagem.php para usar
```

---

## 🗺️ Visão geral do sistema

```
┌──────────────────────────────────────────────────┐
│                  USUÁRIO                          │
│                                                    │
│   ┌──────────┐     ┌──────────┐     ┌──────────┐ │
│   │ Triagem  │────▶│  Salvar  │────▶│  Painel  │ │
│   │(formulário)│   │(INSERT)  │    │(listagem) │ │
│   └──────────┘     └──────────┘     └────┬─────┘ │
│                                          │        │
│                                   ┌──────▼──────┐ │
│                                   │  Paciente   │ │
│                                   │ (detalhes)  │ │
│                                   └─────────────┘ │
└──────────────────────────────────────────────────┘
```

---

**Stack:** PHP 8.2 • SQLite 3 • Apache 2 • Docker • HTML5/CSS3/JS vanilla
