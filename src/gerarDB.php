<?php

$db = new PDO('sqlite:' . __DIR__ . '/banco.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("PRAGMA foreign_keys = ON;");

/*
|--------------------------------------------------------------------------
| ALUNOS
|--------------------------------------------------------------------------
*/

$db->exec("
CREATE TABLE IF NOT EXISTS alunos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    nome TEXT NOT NULL,
    matricula TEXT,
    curso TEXT,
    email TEXT,

    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);
");

/*
|--------------------------------------------------------------------------
| PACIENTES
|--------------------------------------------------------------------------
*/

$db->exec("
CREATE TABLE IF NOT EXISTS pacientes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    nome TEXT NOT NULL,
    cpf TEXT UNIQUE,

    data_nascimento DATE,

    sexo_biologico TEXT,
    raca_cor TEXT,

    estado_civil TEXT,
    escolaridade TEXT,

    renda_familiar TEXT,

    ocupacao TEXT,
    profissao TEXT,

    tipo_moradia TEXT,

    telefone TEXT,
    endereco TEXT,

    observacoes TEXT,

    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);
");

/*
|--------------------------------------------------------------------------
| TRIAGENS
|--------------------------------------------------------------------------
*/

$db->exec("
CREATE TABLE IF NOT EXISTS triagens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    paciente_id INTEGER NOT NULL,
    aluno_id INTEGER NOT NULL,

    data_triagem DATETIME DEFAULT CURRENT_TIMESTAMP,

    peso REAL,
    altura REAL,

    pressao_arterial TEXT,

    observacoes TEXT,

    FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    FOREIGN KEY (aluno_id) REFERENCES alunos(id)
);
");

/*
|--------------------------------------------------------------------------
| DOENÇAS
|--------------------------------------------------------------------------
*/

$db->exec("
CREATE TABLE IF NOT EXISTS doencas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    nome TEXT NOT NULL UNIQUE
);
");

/*
|--------------------------------------------------------------------------
| TRIAGEM X DOENÇAS
|--------------------------------------------------------------------------
*/

$db->exec("
CREATE TABLE IF NOT EXISTS triagem_doencas (
    triagem_id INTEGER NOT NULL,
    doenca_id INTEGER NOT NULL,

    PRIMARY KEY (triagem_id, doenca_id),

    FOREIGN KEY (triagem_id) REFERENCES triagens(id),
    FOREIGN KEY (doenca_id) REFERENCES doencas(id)
);
");

/*
|--------------------------------------------------------------------------
| POPULAÇÃO INICIAL DAS DOENÇAS
|--------------------------------------------------------------------------
*/

$doencas = [
    'Hipertensão',
    'Diabetes',
    'Asma',
    'Doença Cardíaca',
    'AVC',
    'Câncer',
    'Doença Renal',
    'Doença Pulmonar',
    'Alergias',
    'Depressão',
    'Ansiedade',
    'Outra'
];

$stmt = $db->prepare("
    INSERT OR IGNORE INTO doencas(nome)
    VALUES (?)
");

foreach ($doencas as $doenca) {
    $stmt->execute([$doenca]);
}

echo "<h2>Banco criado com sucesso!</h2>";
