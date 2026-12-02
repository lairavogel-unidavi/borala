<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Histórico</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <header>
        <strong>Bora lá</strong>
        <nav>
            <a href="painel.php">Eventos</a>
            <a href="criar-evento.php">Criar evento</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <h1>Meu histórico</h1>
        <h2>Meus eventos</h2>

        <?php foreach ($eventos as $evento): ?>
            <article class="linha-historico">
                <b><?= escapar($evento['titulo']) ?></b>
                <span>
                    <?= escapar($evento['tipo_relacao']) ?> —
                    <?= escapar($evento['status_participacao'] ?? 'publicado') ?>
                </span>
            </article>
        <?php endforeach; ?>

        <h2>Ações registradas</h2>

        <?php foreach ($historico as $item): ?>
            <article class="linha-historico">
                <b><?= escapar($item['titulo']) ?></b>
                <span>
                    <?= escapar($item['acao']) ?> em
                    <?= date('d/m/Y H:i', strtotime($item['criado_em'])) ?>
                </span>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
