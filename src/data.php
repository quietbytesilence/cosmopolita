<?php
// admin.php (versão com links para detalhes)
require 'config.php';

$pacientes = $db->query("
    SELECT *
    FROM pacientes
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Painel Administrativo | Clínica Vida</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(145deg, #e0eafc 0%, #cfdef3 100%);
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', system-ui, sans-serif;
        padding: 2rem 1.5rem;
        min-height: 100vh;
    }

    .admin-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .admin-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2b4c7c 100%);
        border-radius: 1.5rem;
        padding: 1.8rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 15px 30px -12px rgba(0,0,0,0.2);
        color: white;
    }

    .admin-header h1 {
        font-size: 2rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-header h1::before {
        content: "🖥️";
        font-size: 2rem;
    }

    .stats-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 1.5rem;
        padding: 1.2rem 2rem;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
        min-width: 180px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3c72;
    }

    .toolbar {
        background: white;
        border-radius: 1rem;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        padding: 0.3rem 1rem;
        border-radius: 3rem;
        border: 1px solid #e2edf7;
    }

    .search-box input {
        border: none;
        background: transparent;
        padding: 0.6rem 0;
        outline: none;
        width: 220px;
    }

    .table-wrapper {
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 20px 35px -12px rgba(0,0,0,0.15);
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    th {
        background: #1e2f45;
        color: white;
        padding: 1rem 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    td {
        padding: 0.9rem 0.8rem;
        border-bottom: 1px solid #eef2f8;
        vertical-align: middle;
    }

    tr:hover td {
        background-color: #f8fafd;
    }

    .btn-detalhe {
        background: #1e3c72;
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        text-decoration: none;
        font-size: 0.7rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-block;
    }

    .btn-detalhe:hover {
        background: #0f2b4f;
        transform: scale(1.02);
    }

    @media (max-width: 800px) {
        body { padding: 1rem; }
        th, td { font-size: 0.75rem; padding: 0.6rem 0.4rem; }
        .btn-detalhe { font-size: 0.65rem; }
    }
</style>
</head>
<body>
<div class="admin-container">
    <div class="admin-header">
        <h1>Painel Administrativo</h1>
        <p>Gestão completa de pacientes | Clique no nome para ver detalhes</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span style="font-size:2rem;">👥</span>
            <div><strong>Total de pacientes</strong><br><span class="stat-number"><?= count($pacientes) ?></span></div>
        </div>
    </div>

    <div class="toolbar">
        <div class="search-box">
            <span>🔍</span>
            <input type="text" id="searchInput" placeholder="Filtrar nome, CPF, telefone...">
        </div>
    </div>

    <div class="table-wrapper">
        <div class="table-responsive">
            <table id="pacientesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Nascimento</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($pacientes) === 0): ?>
                        <tr><td colspan="6" style="text-align:center;">Nenhum paciente cadastrado</td></tr>
                    <?php else: ?>
                        <?php foreach($pacientes as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['id']) ?></td>
                            <td><a href="paciente.php?id=<?= $p['id'] ?>" style="color:#1e3c72; font-weight:500; text-decoration:none;"><?= htmlspecialchars($p['nome']) ?></a></td>
                            <td><?= htmlspecialchars($p['cpf'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($p['data_nascimento'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($p['telefone'] ?: '—') ?></td>
                            <td><a href="paciente.php?id=<?= $p['id'] ?>" class="btn-detalhe">Ver detalhes</a></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#pacientesTable tbody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
</body>
</html>
