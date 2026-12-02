<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <main class="auth-card largo">
        <h1>Crie sua conta</h1>

        <?php if ($erro): ?>
            <div class="alert erro"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>
                Nome completo
                <input
                    name="nome_completo"
                    value="<?= escapar($dados['nome_completo'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Data de nascimento
                <input
                    type="date"
                    name="data_nascimento"
                    value="<?= escapar($dados['data_nascimento'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Telefone
                <input
                    name="telefone"
                    value="<?= escapar($dados['telefone'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                E-mail
                <input
                    type="email"
                    name="email"
                    value="<?= escapar($dados['email'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Senha
                <input type="password" name="senha" minlength="6" required>
            </label>

            <label class="marcacao">
                <input
                    type="checkbox"
                    name="aceite"
                    value="1"
                    <?= !empty($dados['aceite']) ? 'checked' : '' ?>
                    required
                >
                Li e aceito os <a href="termos.php" target="_blank">termos de uso</a>.
            </label>

            <button type="submit">Criar cadastro</button>
        </form>

        <p class="centralizar">
            <a href="login.php">Voltar para o login</a>
        </p>
    </main>
</body>
</html>
