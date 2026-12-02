<?php
declare(strict_types=1);
require_once __DIR__ . '/../Configuracao/configuracao.php';

abstract class Controlador
{
    protected function exigirLogin(): int
    {
        if (!isset($_SESSION['usuario_id'])) {
            redirecionar('login.php');
        }

        return (int) $_SESSION['usuario_id'];
    }

    protected function renderizar(string $arquivo, array $dados = []): void
    {
        //método extract() transforma as chaves do array em variáveis, e os valores em valores dessas variáveis
        extract($dados);
        require __DIR__ . '/../View/' . $arquivo . '.php';
    }
}
