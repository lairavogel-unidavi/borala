<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eventos - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <header>
        <strong>Bora lá</strong>
        <nav>
            <span>Olá, <?= escapar($usuario['nome_completo']) ?></span>
            <a href="criar-evento.php">Criar evento</a>
            <a href="historico.php">Meu histórico</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <h1>Eventos da região</h1>

        <?php if ($mensagem): ?>
            <div class="alert <?= escapar($mensagem['tipo']) ?>">
                <?= escapar($mensagem['texto']) ?>
            </div>
        <?php endif; ?>

        <section class="grade">
            <?php foreach ($eventos as $evento): ?>
                <article class="cartao">
                    <span class="etiqueta"><?= escapar($evento['categoria']) ?></span>
                    <h2><?= escapar($evento['titulo']) ?></h2>
                    <p><?= nl2br(escapar($evento['descricao'])) ?></p>
                    <p>
                        <b>Quando:</b>
                        <?= date('d/m/Y H:i', strtotime($evento['inicio'])) ?>
                        até <?= date('d/m/Y H:i', strtotime($evento['fim'])) ?>
                    </p>
                    <p>
                        <b>Onde:</b>
                        <?= escapar($evento['localizacao']) ?> —
                        <?= escapar($evento['endereco']) ?>
                    </p>
                    <p>
                        <b>Custo:</b>
                        <?= (float) $evento['custo'] > 0
                            ? 'R$ ' . number_format((float) $evento['custo'], 2, ',', '.')
                            : 'Gratuito' ?>
                    </p>
                    <p>
                        <b>Participantes:</b>
                        <?= (int) $evento['participantes'] ?>
                        <?= $evento['limite_participantes']
                            ? ' / ' . (int) $evento['limite_participantes']
                            : '' ?>
                    </p>
                    <p class="suave">
                        Organizador:
                        <?= $evento['exibir_nome_criador']
                            ? escapar($evento['nome_completo'])
                            : 'não identificado' ?>
                    </p>

                    <div class="acoes-evento">
                        <a class="botao" href="participar.php?id=<?= (int) $evento['id'] ?>">
                            Ver participação
                        </a>

                        <?php if ((int) $evento['usuario_criador_id'] === (int) $usuario['id']): ?>
                            <form
                                method="post"
                                action="cancelar-evento.php"
                                class="formulario-cancelamento"
                            >
                                <input
                                    type="hidden"
                                    name="evento_id"
                                    value="<?= (int) $evento['id'] ?>"
                                >
                                <button type="submit" class="perigo">
                                    Cancelar evento
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <?php if (!$eventos): ?>
            <p>Nenhum evento cadastrado ainda.</p>
        <?php endif; ?>
    </main>
</body>
</html>
