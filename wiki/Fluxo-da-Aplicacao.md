# 🏗️ Fluxo da Aplicação

## Visão geral do fluxo

```
                    ┌───────────────────┐
                    │   index.php        │
                    │  (placeholder)     │
                    └────────┬──────────┘
                             │
                             ▼
         ┌──────────────────────────────────────┐
         │                                       │
         ▼                                       ▼
┌──────────────────┐                  ┌──────────────────┐
│   triagem.php    │                  │    data.php      │
│  (cadastro)      │                  │ (painel admin)   │
└────────┬─────────┘                  └────────┬─────────┘
         │                                     │
         │ (submit form)                       │ (clica no nome)
         ▼                                     ▼
┌──────────────────┐                  ┌──────────────────┐
│  INSERT paciente │                  │  paciente.php    │
│  Mostra mensagem │─────────────────▶│  (detalhes)      │
│  de sucesso      │   (link volta)   │  ?id=N           │
└──────────────────┘                  └──────────────────┘
```

---

## Ciclo de vida de uma triagem

```
1. Aluno acessa triagem.php
        │
2. Preenche formulário com dados do paciente
        │
3. Envia (POST)
        │
4. Sistema executa INSERT na tabela pacientes
        │
5. Mensagem de sucesso é exibida
        │
6. (Sem navegação automática — usuário precisa 
   ir manualmente para data.php)
        │
7. No painel, busca pelo paciente
        │
8. Clica no nome → paciente.php?id=N
        │
9. Visualiza todos os dados cadastrados
```

> **⚠️ Nota:** Não existe fluxo automático entre `triagem.php` e `data.php` — o usuário precisa digitar o URL manualmente ou ter os links adicionados.

---

## Fluxo de dados (request/response)

### Triagem (cadastro)

```
┌─────────┐     POST /triagem.php      ┌──────────────┐     SQL       ┌───────────┐
│ Browser │──────────────────────────▶ │   PHP (PDO)  │──────────────▶│  SQLite   │
│         │◀──────────────────────────│              │◀──────────────│ banco.db  │
└─────────┘     HTML + mensagem        └──────────────┘     result   └───────────┘
```

**Dados enviados (POST):**
| Campo | Type | Tabela |
|-------|------|--------|
| `nome` | TEXT | pacientes |
| `cpf` | TEXT | pacientes |
| `data_nascimento` | DATE | pacientes |
| `sexo_biologico` | TEXT (select) | pacientes |
| `raca_cor` | TEXT (select) | pacientes |
| `estado_civil` | TEXT (select) | pacientes |
| `escolaridade` | TEXT (select) | pacientes |
| `renda_familiar` | TEXT | pacientes |
| `ocupacao` | TEXT | pacientes |
| `profissao` | TEXT | pacientes |
| `telefone` | TEXT | pacientes |
| `doencas[]` | ARRAY (checkbox) | **— NÃO SALVO** |
| `observacoes` | TEXT | pacientes |

> **⚠️ Bug conhecido:** O campo `doencas[]` (checkboxes de doenças pré-existentes) é enviado no POST mas **não é processado** no PHP — não há INSERT na tabela `triagem_doencas` ou qualquer outra. As observações também são recebidas via POST mas não constam na lista de parâmetros do `execute()`.

### Painel administrativo (listagem)

```
┌─────────┐     GET /data.php          ┌──────────────┐     SQL        ┌───────────┐
│ Browser │──────────────────────────▶ │   PHP (PDO)  │──────────────▶│  SQLite   │
│         │◀──────────────────────────│              │◀──────────────│ banco.db  │
└─────────┘     HTML + tabela          └──────────────┘     rows      └───────────┘
```

- Query: `SELECT * FROM pacientes ORDER BY id DESC`
- Filtro: JavaScript no lado do cliente (busca por nome, CPF ou telefona)

### Detalhes do paciente

```
┌─────────┐     GET /paciente.php?id=N   ┌──────────────┐     SQL      ┌───────────┐
│ Browser │────────────────────────────▶ │   PHP (PDO)  │────────────▶│  SQLite   │
│         │◀────────────────────────────│              │◀────────────│ banco.db  │
└─────────┘     HTML + detalhes          └──────────────┘     row     └───────────┘
```

- Validação: `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`
- Query: `SELECT * FROM pacientes WHERE id = ?`
- Tenta buscar doenças em `paciente_doencas` (tabela que **não existe no schema**)

---

## Mapa de navegação atual

```
index.php          → mostra "HELLO WORLD!"
triagem.php        → [sem link para data.php]
data.php           → [sem link para triagem.php]
paciente.php       → link "Voltar ao painel" → admin.php (NÃO EXISTE → 404)
```

### Links que precisam ser adicionados

| Origem | Destino | Sugestão |
|--------|---------|----------|
| `triagem.php` | `data.php` | Botão "Ver pacientes cadastrados" |
| `data.php` | `triagem.php` | Botão "Nova triagem" |
| `paciente.php` | `data.php` | Corrigir link de `admin.php` para `data.php` |

---

## Tratamento de erros

| Cenário | Comportamento |
|---------|---------------|
| ID inválido em `paciente.php` | Die com "Paciente não especificado ou ID inválido." |
| Paciente não encontrado | Die com "Paciente não encontrado." |
| CPF duplicado | Exceção PDO (UNIQUE constraint) — sem tratamento |
| Banco não existe | Exceção PDO — sem tratamento |
