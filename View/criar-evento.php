<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar evento</title>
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
        <h1>Criar evento</h1>

        <?php if ($erro): ?>
            <div class="alert erro"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>
                Título*
                <input
                    name="titulo"
                    value="<?= escapar($dados['titulo'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Descrição*
                <textarea name="descricao" required><?= escapar($dados['descricao'] ?? '') ?></textarea>
            </label>

            <div class="duas-colunas">
                <label>
                    Início*
                    <input
                        type="datetime-local"
                        name="inicio"
                        value="<?= escapar($dados['inicio'] ?? '') ?>"
                        required
                    >
                </label>

                <label>
                    Fim*
                    <input
                        type="datetime-local"
                        name="fim"
                        value="<?= escapar($dados['fim'] ?? '') ?>"
                        required
                    >
                </label>
            </div>

            <label>
                Localização / cidade*
                <input
                    name="localizacao"
                    value="<?= escapar($dados['localizacao'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Endereço*
                <input
                    name="endereco"
                    value="<?= escapar($dados['endereco'] ?? '') ?>"
                    required
                >
            </label>

            <label>
                Categoria*
                <input
                    name="categoria"
                    value="<?= escapar($dados['categoria'] ?? '') ?>"
                    required
                >
            </label>

            <div class="duas-colunas">
                <label>
                    Custo (R$)
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="custo"
                        value="<?= escapar($dados['custo'] ?? '0') ?>"
                    >
                </label>

                <label>
                    Limite de participantes
                    <input
                        type="number"
                        min="1"
                        name="limite_participantes"
                        value="<?= escapar($dados['limite_participantes'] ?? '') ?>"
                    >
                </label>
            </div>

            <label class="marcacao">
                <input
                    type="checkbox"
                    name="exibir_nome_criador"
                    value="1"
                    <?= !isset($dados['exibir_nome_criador']) || $dados['exibir_nome_criador'] ? 'checked' : '' ?>
                >
                Exibir meu nome como organizador
            </label>

            <button type="submit">Publicar evento</button>
        </form>
    </main>
</body>
</html>
