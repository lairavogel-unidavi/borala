<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <main class="auth-card">
        <h1>Bora lá</h1>
        <p class="subtitle">Eventos da sua região</p>

        <?php if ($mensagem = obterMensagem()): ?>
            <div class="alert <?= escapar($mensagem['tipo']) ?>">
                <?= escapar($mensagem['texto']) ?>
            </div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert erro"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>
                E-mail
                <input type="email" name="email" required>
            </label>

            <label>
                Senha
                <input type="password" name="senha" required>
            </label>

            <label>
                Data de nascimento
                <input type="date" name="data_nascimento" required>
            </label>

            <button type="submit">Entrar</button>
        </form>

        <p class="centralizar">Ainda não tem cadastro?</p>
        <a class="botao secundario" href="cadastro.php">Cadastrar</a>
    </main>
</body>
</html>
