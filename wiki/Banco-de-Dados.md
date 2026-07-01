# 🗄️ Banco de Dados

## Tecnologia

- **SQLite 3** via PDO (PHP Data Objects)
- Arquivo: `src/banco.db`
- Gerenciamento de schema: script `gerarDB.php`

---

## 📐 Diagrama de entidades

```
┌─────────────────────┐       ┌─────────────────────┐
│      alunos         │       │     pacientes        │
├─────────────────────┤       ├─────────────────────┤
│ id (PK)             │       │ id (PK)             │
│ nome                │       │ nome                │
│ matricula           │       │ cpf (UNIQUE)        │
│ curso               │       │ data_nascimento     │
│ email               │       │ sexo_biologico      │
│ criado_em           │       │ raca_cor            │
└──────────┬──────────┘       │ estado_civil        │
           │                  │ escolaridade        │
           │ 1                │ renda_familiar      │
           │                  │ ocupacao            │
           ▼                  │ profissao           │
┌─────────────────────┐       │ tipo_moradia        │
│      triagens       │       │ telefone            │
├─────────────────────┤       │ endereco            │
│ id (PK)             │       │ observacoes         │
│ paciente_id (FK) ───┤──┐   │ criado_em           │
│ aluno_id (FK) ──────┤  │   └─────────────────────┘
│ data_triagem        │  │
│ peso                │  │
│ altura              │  │
│ pressao_arterial    │  │
│ observacoes         │  │
└──────────┬──────────┘  │
           │             │
           │ M           │ 1
           ▼             ▼
┌─────────────────────┐
│  triagem_doencas    │
├─────────────────────┤
│ triagem_id (FK) ────┤
│ doenca_id (FK) ─────┤
│ PRIMARY KEY (ambos) │
└─────────────────────┘
           │ M
           │
           ▼
┌─────────────────────┐
│      doencas        │
├─────────────────────┤
│ id (PK)             │
│ nome (UNIQUE)       │
└─────────────────────┘
```

---

## 📋 Tabelas

### 1. `alunos`

Alunos (estagiários) que realizam as triagens na clínica.

| Coluna | Tipo | Restrições | Descrição |
|--------|------|------------|-----------|
| `id` | INTEGER | PRIMARY KEY AUTOINCREMENT | Identificador único |
| `nome` | TEXT | NOT NULL | Nome completo do aluno |
| `matricula` | TEXT | — | Número de matrícula universitária |
| `curso` | TEXT | — | Curso de graduação |
| `email` | TEXT | — | E-mail de contato |
| `criado_em` | DATETIME | DEFAULT CURRENT_TIMESTAMP | Data de cadastro |

### 2. `pacientes`

Dados sociodemográficos completos dos pacientes.

| Coluna | Tipo | Restrições | Descrição |
|--------|------|------------|-----------|
| `id` | INTEGER | PRIMARY KEY AUTOINCREMENT | Identificador único |
| `nome` | TEXT | NOT NULL | Nome completo |
| `cpf` | TEXT | UNIQUE | Cadastro de Pessoa Física |
| `data_nascimento` | DATE | — | Data de nascimento |
| `sexo_biologico` | TEXT | — | Masculino / Feminino |
| `raca_cor` | TEXT | — | Branca / Preta / Parda / Amarela / Indígena |
| `estado_civil` | TEXT | — | Solteiro(a) / Casado(a) / Divorciado(a) / Viúvo(a) |
| `escolaridade` | TEXT | — | Fundamental / Médio / Superior / Pós-graduação |
| `renda_familiar` | TEXT | — | Renda familiar em reais |
| `ocupacao` | TEXT | — | Trabalho atual / situação profissional |
| `profissao` | TEXT | — | Profissão ou formação |
| `tipo_moradia` | TEXT | — | Tipo de moradia **(não usado no formulário)** |
| `telefone` | TEXT | — | Telefone de contato |
| `endereco` | TEXT | — | Endereço residencial **(não usado no formulário)** |
| `observacoes` | TEXT | — | Observações gerais **(enviado mas não salvo — bug)** |
| `criado_em` | DATETIME | DEFAULT CURRENT_TIMESTAMP | Data de cadastro |

> **⚠️ Colunas não utilizadas:** `tipo_moradia` e `endereco` existem no schema mas não estão no formulário de cadastro. Elas podem ser integradas futuramente.

### 3. `triagens`

Registro das sessões de triagem, vinculando paciente e aluno com dados clínicos.

| Coluna | Tipo | Restrições | Descrição |
|--------|------|------------|-----------|
| `id` | INTEGER | PRIMARY KEY AUTOINCREMENT | Identificador único |
| `paciente_id` | INTEGER | FK → pacientes(id) NOT NULL | Paciente atendido |
| `aluno_id` | INTEGER | FK → alunos(id) NOT NULL | Aluno responsável |
| `data_triagem` | DATETIME | DEFAULT CURRENT_TIMESTAMP | Momento da triagem |
| `peso` | REAL | — | Peso em kg |
| `altura` | REAL | — | Altura em metros |
| `pressao_arterial` | TEXT | — | Pressão arterial (ex: "120/80") |
| `observacoes` | TEXT | — | Observações da triagem |

> **⚠️ Nota:** Esta tabela tem o schema completo, mas o formulário atual (`triagem.php`) **não possui interface para criar triagens** — apenas cadastra pacientes. O INSERT na tabela `triagens` precisaria ser implementado separadamente.

### 4. `doencas`

Catálogo de doenças pré-existentes, populado automaticamente pelo `gerarDB.php`.

| Coluna | Tipo | Restrições | Descrição |
|--------|------|------------|-----------|
| `id` | INTEGER | PRIMARY KEY AUTOINCREMENT | Identificador único |
| `nome` | TEXT | NOT NULL UNIQUE | Nome da doença |

**Dados iniciais (12 doenças):**

| # | Doença |
|---|--------|
| 1 | Hipertensão |
| 2 | Diabetes |
| 3 | Asma |
| 4 | Doença Cardíaca |
| 5 | AVC |
| 6 | Câncer |
| 7 | Doença Renal |
| 8 | Doença Pulmonar |
| 9 | Alergias |
| 10 | Depressão |
| 11 | Ansiedade |
| 12 | Outra |

### 5. `triagem_doencas`

Tabela de associação muitos-para-muitos entre triagens e doenças.

| Coluna | Tipo | Restrições | Descrição |
|--------|------|------------|-----------|
| `triagem_id` | INTEGER | FK → triagens(id), PRIMARY KEY | Triagem associada |
| `doenca_id` | INTEGER | FK → doencas(id), PRIMARY KEY | Doença associada |

---

## 🔗 Relacionamentos

| De | Para | Tipo | Descrição |
|----|------|------|-----------|
| `triagens.paciente_id` | `pacientes.id` | N:1 | Um paciente pode ter várias triagens |
| `triagens.aluno_id` | `alunos.id` | N:1 | Um aluno pode realizar várias triagens |
| `triagem_doencas.triagem_id` | `triagens.id` | N:1 | Uma triagem pode registrar várias doenças |
| `triagem_doencas.doenca_id` | `doencas.id` | N:1 | Uma doença pode aparecer em várias triagens |

---

## ⚙️ Script de inicialização (`gerarDB.php`)

O script `gerarDB.php` deve ser acessado **uma única vez via navegador** após a subida do container:

```
http://localhost:9090/gerarDB.php
```

Ele executa:
1. Criação de todas as 5 tabelas (com `IF NOT EXISTS`)
2. População da tabela `doencas` com 12 registros (via `INSERT OR IGNORE`)
3. Exibe mensagem de confirmação

> **⚠️ Atenção:** O script é **idempotente** — pode ser executado múltiplas vezes sem duplicar dados (graças ao `IF NOT EXISTS` e `INSERT OR IGNORE`).

---

## 🔌 Configuração da conexão

`config.php`:
```php
$db = new PDO('sqlite:' . __DIR__ . '/banco.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("PRAGMA foreign_keys = ON;");
```

- Banco localizado no mesmo diretório dos PHP files (`src/`)
- Modo de erro: exceções (`ERRMODE_EXCEPTION`)
- Chaves estrangeiras: ativadas via PRAGMA
