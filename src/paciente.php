<?php
// paciente.php - Exibe detalhes completos de um paciente
require 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Paciente não especificado ou ID inválido.');
}

// Buscar dados do paciente
$stmt = $db->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt->execute([$id]);
$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {
    die('Paciente não encontrado.');
}

// Buscar doenças pré-existentes (assumindo tabela paciente_doencas)
// Se não existir essa tabela, comente ou adapte.
$doencas = [];
try {
    $stmtDoencas = $db->prepare("SELECT doenca FROM paciente_doencas WHERE paciente_id = ?");
    $stmtDoencas->execute([$id]);
    $doencas = $stmtDoencas->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    // Tabela pode não existir - ignora
}

// Observações: assumindo campo `observacoes` na tabela pacientes
$observacoes = $paciente['observacoes'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detalhes do Paciente | Clínica Vida</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(145deg, #e0eafc 0%, #cfdef3 100%);
        font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
        padding: 2rem 1.5rem;
        min-height: 100vh;
    }

    .details-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 1.5rem;
        background: white;
        padding: 0.5rem 1.2rem;
        border-radius: 2rem;
        text-decoration: none;
        color: #1e3c72;
        font-weight: 500;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: 0.2s;
    }

    .back-link:hover {
        background: #1e3c72;
        color: white;
        transform: translateX(-3px);
    }

    .patient-card {
        background: white;
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0 25px 40px -12px rgba(0,0,0,0.2);
    }

    .card-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2b4c7c 100%);
        padding: 2rem;
        color: white;
    }

    .card-header h1 {
        font-size: 1.8rem;
        margin-bottom: 0.3rem;
    }

    .card-header p {
        opacity: 0.8;
    }

    .card-body {
        padding: 2rem;
    }

    .info-section {
        margin-bottom: 2rem;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 1rem;
    }

    .info-section h2 {
        font-size: 1.3rem;
        color: #1e3c72;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem;
    }

    .info-item {
        background: #f8fafc;
        border-radius: 1rem;
        padding: 0.8rem 1rem;
    }

    .info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #5a6e8a;
        font-weight: 600;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 500;
        color: #0f172a;
        margin-top: 0.2rem;
        word-break: break-word;
    }

    .doencas-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-top: 0.5rem;
    }

    .doenca-tag {
        background: #eef2ff;
        color: #1e3c72;
        padding: 0.3rem 1rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .observacao-text {
        background: #fef9e3;
        border-left: 4px solid #f5b042;
        padding: 1rem;
        border-radius: 1rem;
        font-style: italic;
    }

    @media (max-width: 650px) {
        body { padding: 1rem; }
        .card-body { padding: 1.2rem; }
        .info-grid { grid-template-columns: 1fr; }
    }
</style>
</head>
<body>
<div class="details-container">
    <a href="admin.php" class="back-link">← Voltar ao painel</a>

    <div class="patient-card">
        <div class="card-header">
            <h1><?= htmlspecialchars($paciente['nome']) ?></h1>
            <p>Protocolo #<?= str_pad($paciente['id'], 6, '0', STR_PAD_LEFT) ?> | Cadastro: <?= date('d/m/Y H:i', strtotime($paciente['criado_em'] ?? 'now')) ?></p>
        </div>
        <div class="card-body">
            <!-- Dados pessoais -->
            <div class="info-section">
                <h2>📋 Dados Pessoais</h2>
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">CPF</div><div class="info-value"><?= htmlspecialchars($paciente['cpf'] ?: 'Não informado') ?></div></div>
                    <div class="info-item"><div class="info-label">Data de Nascimento</div><div class="info-value"><?= htmlspecialchars($paciente['data_nascimento'] ?: 'Não informada') ?></div></div>
                    <div class="info-item"><div class="info-label">Sexo Biológico</div><div class="info-value"><?= htmlspecialchars($paciente['sexo_biologico'] ?: '—') ?></div></div>
                    <div class="info-item"><div class="info-label">Raça/Cor</div><div class="info-value"><?= htmlspecialchars($paciente['raca_cor'] ?: '—') ?></div></div>
                    <div class="info-item"><div class="info-label">Estado Civil</div><div class="info-value"><?= htmlspecialchars($paciente['estado_civil'] ?: '—') ?></div></div>
                    <div class="info-item"><div class="info-label">Telefone</div><div class="info-value"><?= htmlspecialchars($paciente['telefone'] ?: 'Não informado') ?></div></div>
                </div>
            </div>

            <!-- Escolaridade e renda -->
            <div class="info-section">
                <h2>🏫 Socioeconômico</h2>
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">Escolaridade</div><div class="info-value"><?= htmlspecialchars($paciente['escolaridade'] ?: '—') ?></div></div>
                    <div class="info-item"><div class="info-label">Renda Familiar (R$)</div><div class="info-value"><?= htmlspecialchars($paciente['renda_familiar'] ?: 'Não informada') ?></div></div>
                    <div class="info-item"><div class="info-label">Ocupação</div><div class="info-value"><?= htmlspecialchars($paciente['ocupacao'] ?: '—') ?></div></div>
                    <div class="info-item"><div class="info-label">Profissão</div><div class="info-value"><?= htmlspecialchars($paciente['profissao'] ?: '—') ?></div></div>
                </div>
            </div>

            <!-- Doenças pré-existentes -->
            <div class="info-section">
                <h2>🩺 Condições de Saúde</h2>
                <div class="info-item" style="background: transparent; padding-left: 0;">
                    <div class="info-label">Doenças pré-existentes</div>
                    <div class="doencas-list">
                        <?php if (empty($doencas)): ?>
                            <span class="doenca-tag" style="background:#e9eef3;">Nenhuma informada</span>
                        <?php else: ?>
                            <?php foreach ($doencas as $d): ?>
                                <span class="doenca-tag"><?= htmlspecialchars($d) ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Observações -->
            <?php if (!empty($observacoes)): ?>
            <div class="info-section">
                <h2>📝 Observações</h2>
                <div class="observacao-text">
                    <?= nl2br(htmlspecialchars($observacoes)) ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
