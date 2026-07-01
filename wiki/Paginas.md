# 📄 Páginas da Aplicação

## Índice

1. [index.php](#-indexphp)
2. [triagem.php](#-triagemphp)
3. [data.php](#-dataphp)
4. [paciente.php](#-pacientephp)
5. [gerarDB.php](#-gerardbphp)
6. [config.php](#-configphp)

---

## 🏠 `index.php`

**Propósito:** Página inicial placeholder.

**Status:** ⏳ Não implementada — exibe apenas "HELLO WORLD!".

**Código:**
```php
<?php
echo "<h1>HELLO WORLD!</h1>";
?>
```

**Sugestão:** Substituir por uma landing page com links para `triagem.php` e `data.php`.

---

## 📝 `triagem.php`

**Propósito:** Formulário de cadastro de pacientes (Ficha de Triagem).

**URL:** `http://localhost:9090/triagem.php`

### Comportamento

| Método | Ação |
|--------|------|
| `GET` | Exibe o formulário vazio |
| `POST` | Valida e insere paciente no banco |

### Formulário

**Campos:**

| Campo | Tipo HTML | Obrigatório | Armazenado? |
|-------|-----------|-------------|-------------|
| `nome` | text | ✅ Sim | ✅ `pacientes.nome` |
| `cpf` | text | Não | ✅ `pacientes.cpf` |
| `data_nascimento` | date | Não | ✅ `pacientes.data_nascimento` |
| `sexo_biologico` | select (Masculino/Feminino) | Não | ✅ `pacientes.sexo_biologico` |
| `raca_cor` | select (Branca/Preta/Parda/Amarela/Indígena) | Não | ✅ `pacientes.raca_cor` |
| `estado_civil` | select (4 opções) | Não | ✅ `pacientes.estado_civil` |
| `escolaridade` | select (4 opções) | Não | ✅ `pacientes.escolaridade` |
| `renda_familiar` | text | Não | ✅ `pacientes.renda_familiar` |
| `ocupacao` | text | Não | ✅ `pacientes.ocupacao` |
| `profissao` | text | Não | ✅ `pacientes.profissao` |
| `telefone` | text | Não | ✅ `pacientes.telefone` |
| `doencas[]` | checkbox (6 opções) | Não | ❌ **Bug: não salvo** |
| `observacoes` | textarea | Não | ❌ **Bug: não salvo** |

### Query executada

```sql
INSERT INTO pacientes (nome, cpf, data_nascimento, sexo_biologico, raca_cor, 
                       estado_civil, escolaridade, renda_familiar, ocupacao, 
                       profissao, telefone)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
```

> **⚠️ Bugs conhecidos:**
> - O campo `observacoes` é enviado no POST mas **não está na lista do `execute()`**
> - Os checkboxes `doencas[]` são exibidos mas **ignorados no PHP**
> - Não há link para o painel administrativo (`data.php`)
> - Sem proteção CSRF
> - Sem sanitização além do placeholder `?`

### Estilo

- Layout responsivo com grid CSS (2 colunas em desktop, 1 em mobile)
- Gradiente azul escuro no cabeçalho
- Checkboxes estilizados em grid de 3 colunas
- Mensagem de sucesso com animação fadeIn

---

## 📊 `data.php`

**Propósito:** Painel administrativo com listagem de todos os pacientes.

**URL:** `http://localhost:9090/data.php`

### Comportamento

| Método | Ação |
|--------|------|
| `GET` | Busca e exibe todos os pacientes |

### Query executada

```sql
SELECT * FROM pacientes ORDER BY id DESC
```

### Funcionalidades

- **Tabela responsiva** com colunas: ID, Nome, CPF, Nascimento, Telefone, Ações
- **Busca/filtro em tempo real** via JavaScript (`keyup` no campo de busca)
- **Cards de estatísticas** — Total de pacientes
- **Links para detalhes** — Nome do paciente clicável → `paciente.php?id=N`

### Filtro JavaScript

```javascript
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#pacientesTable tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
```

O filtro busca em **todas as colunas** da linha, não apenas em campos específicos.

### Interface

| Componente | Descrição |
|------------|-----------|
| Header | Gradiente azul com ícone monitor |
| Stats | Card com contagem total de pacientes |
| Toolbar | Caixa de busca com ícone de lupa |
| Tabela | Design limpo com hover e links |

> **⚠️ Observação:** O arquivo se identifica como `admin.php` (comentário no topo: `// admin.php (versão com links para detalhes)`), mas não existe um arquivo `admin.php` — `paciente.php` linka para `admin.php` que resulta em 404.

---

## 👤 `paciente.php`

**Propósito:** Exibe detalhes completos de um paciente específico.

**URL:** `http://localhost:9090/paciente.php?id=N`

### Parâmetros

| Parâmetro | Tipo | Validação | Obrigatório |
|-----------|------|-----------|-------------|
| `id` | GET | `FILTER_VALIDATE_INT` | ✅ Sim |

### Validação

```php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Paciente não especificado ou ID inválido.');
}
```

### Queries executadas

**1. Dados do paciente (sempre executa):**
```sql
SELECT * FROM pacientes WHERE id = ?
```

**2. Doenças do paciente (try/catch — pode falhar silenciosamente):**
```sql
SELECT doenca FROM paciente_doencas WHERE paciente_id = ?
```

### Seções exibidas

| Seção | Campos | Ícone |
|-------|--------|-------|
| Dados Pessoais | CPF, Data de Nascimento, Sexo, Raça/Cor, Estado Civil, Telefone | 📋 |
| Socioeconômico | Escolaridade, Renda, Ocupação, Profissão | 🏫 |
| Condições de Saúde | Doenças pré-existentes (tags) | 🩺 |
| Observações | Texto completo (se existir) | 📝 |

### Formatação

- Protocolo: `#000001` (ID com 6 dígitos, zero-padded)
- Data de cadastro: `d/m/Y H:i`
- Observações: `nl2br()` para quebras de linha

> **⚠️ Bugs conhecidos:**
> - O link "Voltar ao painel" aponta para `admin.php` (que **não existe**), deveria apontar para `data.php`
> - A query de doenças busca na tabela `paciente_doencas`, que **não existe no schema atual** — sempre cai no `catch` e retorna lista vazia
> - As doenças selecionadas no formulário de triagem nunca são salvas, então mesmo que a tabela existisse, não haveria dados

---

## ⚙️ `gerarDB.php`

**Propósito:** Script de inicialização do banco de dados (migration + seed).

**URL:** `http://localhost:9090/gerarDB.php`

### O que faz

1. Conecta ao SQLite (cria `banco.db` se não existir)
2. Cria 5 tabelas com `CREATE TABLE IF NOT EXISTS`
3. Popula 12 doenças com `INSERT OR IGNORE`
4. Exibe "Banco criado com sucesso!"

### Tabelas criadas

| Ordem | Tabela | Depende de |
|-------|--------|------------|
| 1 | `alunos` | — |
| 2 | `pacientes` | — |
| 3 | `triagens` | alunos, pacientes |
| 4 | `doencas` | — |
| 5 | `triagem_doencas` | triagens, doencas |

> **⚠️ Cuidado:** Este script é acessível publicamente. Qualquer pessoa pode recriar o banco e perder dados.

---

## 🔌 `config.php`

**Propósito:** Conexão central com o banco de dados.

**Incluído por:** `triagem.php`, `data.php`, `paciente.php`

### Código

```php
<?php
$db = new PDO('sqlite:' . __DIR__ . '/banco.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("PRAGMA foreign_keys = ON;");
```

### Configurações

| Diretiva | Valor |
|----------|-------|
| Driver | SQLite via PDO |
| Arquivo | `banco.db` no mesmo diretório |
| Modo de erro | `ERRMODE_EXCEPTION` (lança exceções) |
| Chaves estrangeiras | Ativadas via PRAGMA |

> **⚠️ Nota:** A variável `$db` é global e definida no escopo raiz do arquivo — funciona por inclusão direta com `require`.
