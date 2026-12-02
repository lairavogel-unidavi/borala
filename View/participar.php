<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Participação</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <header>
        <strong>Bora lá</strong>
        <nav>
            <a href="painel.php">Eventos</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="formulario">
        <h1><?= escapar($evento['titulo']) ?></h1>
        <p><?= nl2br(escapar($evento['descricao'])) ?></p>
        <p>
            <b>Data:</b>
            <?= date('d/m/Y H:i', strtotime($evento['inicio'])) ?>
            até <?= date('d/m/Y H:i', strtotime($evento['fim'])) ?>
        </p>
        <p>
            <b>Local:</b>
            <?= escapar($evento['localizacao']) ?> —
            <?= escapar($evento['endereco']) ?>
        </p>
        <p>
            <b>Vagas:</b>
            <?= (int) $evento['participantes'] ?>
            <?= $evento['limite_participantes']
                ? ' / ' . (int) $evento['limite_participantes']
                : '' ?>
        </p>

        <?php if ($situacao === 'confirmada'): ?>
            <div class="alert sucesso">Sua participação está confirmada.</div>
            <form method="post">
                <input type="hidden" name="acao" value="cancelar">
                <button type="submit" class="perigo">Cancelar participação</button>
            </form>
        <?php elseif ($situacao === 'cancelada'): ?>
            <div class="alert">Sua participação foi cancelada.</div>
            <form method="post">
                <input type="hidden" name="acao" value="confirmar">
                <button type="submit">Confirmar novamente</button>
            </form>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="acao" value="confirmar">
                <button type="submit">Confirmar participação</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
