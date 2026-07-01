<?php
require 'config.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $db->prepare("
        INSERT INTO pacientes (
            nome,
            cpf,
            data_nascimento,
            sexo_biologico,
            raca_cor,
            estado_civil,
            escolaridade,
            renda_familiar,
            ocupacao,
            profissao,
            telefone
        )
        VALUES (
            ?,?,?,?,?,?,?,?,?,?,?
        )
    ");

    $stmt->execute([
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['data_nascimento'],
        $_POST['sexo_biologico'],
        $_POST['raca_cor'],
        $_POST['estado_civil'],
        $_POST['escolaridade'],
        $_POST['renda_familiar'],
        $_POST['ocupacao'],
        $_POST['profissao'],
        $_POST['telefone']
    ]);

    $mensagem = "Triagem cadastrada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Triagem de Pacientes | Clínica Vida</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(145deg, #e0eafc 0%, #cfdef3 100%);
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', system-ui, -apple-system, sans-serif;
        padding: 2rem 1.5rem;
        min-height: 100vh;
    }

    /* Container principal */
    .card {
        max-width: 1100px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 2rem;
        box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25), 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        box-shadow: 0 30px 55px -12px rgba(0, 0, 0, 0.3);
    }

    /* Cabeçalho interno */
    .form-header {
        background: #1e3c72;
        background: linear-gradient(135deg, #1e3c72 0%, #2b4c7c 100%);
        padding: 1.8rem 2rem;
        text-align: center;
    }

    .form-header h1 {
        color: white;
        font-size: 1.9rem;
        font-weight: 600;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .form-header h1::before {
        content: "📋";
        font-size: 2rem;
        font-weight: normal;
    }

    .form-header p {
        color: rgba(255,255,255,0.85);
        margin-top: 8px;
        font-size: 0.95rem;
    }

    /* Conteúdo do formulário */
    .form-content {
        padding: 2rem 2rem 2.5rem;
    }

    /* Mensagem de sucesso */
    .success-message {
        background: #e0f2e9;
        border-left: 6px solid #2c7a4d;
        color: #1e4a36;
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        animation: fadeSlideIn 0.4s ease;
    }

    .success-message::before {
        content: "✅";
        font-size: 1.4rem;
    }

    @keyframes fadeSlideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Grid do formulário */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem 2rem;
    }

    /* Campos que ocupam largura total */
    .full-width {
        grid-column: 1 / -1;
    }

    /* Estilos para cada grupo (label + campo) */
    .input-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .input-group label {
        font-weight: 600;
        color: #1f2e45;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .input-group label i {
        font-weight: normal;
        font-style: normal;
        font-size: 1rem;
    }

    input, select, textarea {
        font-family: inherit;
        font-size: 0.95rem;
        padding: 0.85rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 1rem;
        background-color: #ffffff;
        transition: all 0.2s ease;
        outline: none;
        width: 100%;
        color: #0f172a;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #2c7da0;
        box-shadow: 0 0 0 4px rgba(44, 125, 160, 0.15);
    }

    input:hover, select:hover, textarea:hover {
        border-color: #94a3b8;
    }

    /* Checkboxes estilizadas */
    .checkbox-section {
        margin-top: 0.5rem;
    }

    .checkbox-section h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1f2e45;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .checkbox-section h3::before {
        content: "🩺";
        font-size: 1.2rem;
    }

    .checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 0.8rem 1.2rem;
        background: #f9fafc;
        padding: 1.2rem 1.5rem;
        border-radius: 1.2rem;
        border: 1px solid #ecf3f9;
    }

    .checkbox-grid label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        color: #1e2f41;
        cursor: pointer;
        transition: color 0.2s;
        font-size: 0.95rem;
    }

    .checkbox-grid label:hover {
        color: #2c7da0;
    }

    input[type="checkbox"] {
        width: 1.1rem;
        height: 1.1rem;
        accent-color: #2c7da0;
        margin: 0;
        cursor: pointer;
        flex-shrink: 0;
    }

    /* Botão principal */
    .action-button {
        margin-top: 2rem;
        text-align: center;
    }

    button {
        background: linear-gradient(95deg, #1e3c72 0%, #2b4c7c 100%);
        border: none;
        padding: 1rem 2.5rem;
        font-size: 1rem;
        font-weight: 700;
        color: white;
        border-radius: 3rem;
        cursor: pointer;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        letter-spacing: 0.3px;
        box-shadow: 0 6px 14px rgba(30, 60, 114, 0.25);
    }

    button::before {
        content: "💾";
        font-size: 1.2rem;
    }

    button:hover {
        transform: translateY(-2px);
        background: linear-gradient(95deg, #163458 0%, #1f3f64 100%);
        box-shadow: 0 12px 20px rgba(30, 60, 114, 0.35);
    }

    button:active {
        transform: translateY(1px);
    }

    /* Ajustes responsivos */
    @media (max-width: 750px) {
        body {
            padding: 1rem;
        }
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1.2rem;
        }
        .form-content {
            padding: 1.5rem;
        }
        .form-header h1 {
            font-size: 1.5rem;
        }
        .checkbox-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .checkbox-grid {
            grid-template-columns: 1fr;
        }
        button {
            width: 100%;
            justify-content: center;
        }
        .input-group label {
            font-size: 0.8rem;
        }
    }

    /* Pequenos detalhes */
    hr {
        margin: 1rem 0;
        border: none;
        height: 1px;
        background: linear-gradient(to right, #e2e8f0, transparent);
    }

    textarea {
        resize: vertical;
        min-height: 90px;
    }

    /* Placeholder mais suave */
    ::placeholder {
        color: #b9c2d0;
        font-weight: 400;
    }
</style>
</head>
<body>

<div class="card">
    <div class="form-header">
        <h1>Ficha de Triagem</h1>
        <p>Informações sociodemográficas e de saúde</p>
    </div>

    <div class="form-content">
        <?php if($mensagem): ?>
            <div class="success-message">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-grid">
                <!-- Nome completo -->
                <div class="input-group full-width">
                    <label>👤 Nome Completo <span style="color:#e53e3e;">*</span></label>
                    <input type="text" name="nome" placeholder="Ex: Maria da Silva Oliveira" required>
                </div>

                <!-- CPF e Telefone -->
                <div class="input-group">
                    <label>🆔 CPF</label>
                    <input type="text" name="cpf" placeholder="000.000.000-00">
                </div>

                <div class="input-group">
                    <label>📞 Telefone</label>
                    <input type="text" name="telefone" placeholder="(00) 00000-0000">
                </div>

                <!-- Data Nasc e Sexo -->
                <div class="input-group">
                    <label>🎂 Data de Nascimento</label>
                    <input type="date" name="data_nascimento">
                </div>

                <div class="input-group">
                    <label>⚥ Sexo Biológico</label>
                    <select name="sexo_biologico">
                        <option>Masculino</option>
                        <option>Feminino</option>
                    </select>
                </div>

                <!-- Raça/Cor -->
                <div class="input-group">
                    <label>🌈 Raça/Cor</label>
                    <select name="raca_cor">
                        <option>Branca</option>
                        <option>Preta</option>
                        <option>Parda</option>
                        <option>Amarela</option>
                        <option>Indígena</option>
                    </select>
                </div>

                <!-- Estado Civil -->
                <div class="input-group">
                    <label>💍 Estado Civil</label>
                    <select name="estado_civil">
                        <option>Solteiro(a)</option>
                        <option>Casado(a)</option>
                        <option>Divorciado(a)</option>
                        <option>Viúvo(a)</option>
                    </select>
                </div>

                <!-- Escolaridade -->
                <div class="input-group">
                    <label>📚 Escolaridade</label>
                    <select name="escolaridade">
                        <option>Fundamental</option>
                        <option>Médio</option>
                        <option>Superior</option>
                        <option>Pós-graduação</option>
                    </select>
                </div>

                <!-- Renda Familiar -->
                <div class="input-group">
                    <label>💰 Renda Familiar (R$)</label>
                    <input type="text" name="renda_familiar" placeholder="Ex: 3.500,00">
                </div>

                <!-- Ocupação -->
                <div class="input-group">
                    <label>🏢 Ocupação</label>
                    <input type="text" name="ocupacao" placeholder="Trabalho atual / situação">
                </div>

                <!-- Profissão -->
                <div class="input-group full-width">
                    <label>🧑‍⚕️ Profissão / Formação</label>
                    <input type="text" name="profissao" placeholder="Ex: Técnico de enfermagem, professor(a)...">
                </div>

                <!-- Doenças pré-existentes -->
                <div class="full-width checkbox-section">
                    <h3>Doenças Pré-existentes</h3>
                    <div class="checkbox-grid">
                        <label><input type="checkbox" name="doencas[]" value="Hipertensão"> Hipertensão</label>
                        <label><input type="checkbox" name="doencas[]" value="Diabetes"> Diabetes</label>
                        <label><input type="checkbox" name="doencas[]" value="Asma"> Asma</label>
                        <label><input type="checkbox" name="doencas[]" value="Doença Cardíaca"> Doença Cardíaca</label>
                        <label><input type="checkbox" name="doencas[]" value="AVC"> AVC</label>
                        <label><input type="checkbox" name="doencas[]" value="Câncer"> Câncer</label>
                    </div>
                </div>

                <!-- Observações -->
                <div class="input-group full-width">
                    <label>📝 Observações gerais</label>
                    <textarea name="observacoes" rows="4" placeholder="Alergias, cirurgias anteriores, histórico familiar, outras condições..."></textarea>
                </div>
            </div>

            <div class="action-button">
                <button type="submit">Salvar Triagem</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
