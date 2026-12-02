<?php

declare(strict_types=1);

require_once __DIR__ . '/Controlador.php';
require_once __DIR__ . '/../Model/Usuario.php';
require_once __DIR__ . '/../Model/Evento.php';
require_once __DIR__ . '/../Model/Historico.php';

final class EventoController extends Controlador
{
    public function painel(): void
    {
        $id = $this->exigirLogin();

        $this->renderizar('painel', [
            'usuario' => Usuario::buscar($id),
            'eventos' => Evento::listarAtivos(),
            'mensagem' => obterMensagem(),
        ]);
    }

    public function criar(): void
    {
        $id = $this->exigirLogin();
        $erro = null;
        $dados = $_POST;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                empty($_POST['titulo'])
                || empty($_POST['descricao'])
                || empty($_POST['inicio'])
                || empty($_POST['fim'])
                || empty($_POST['localizacao'])
                || empty($_POST['endereco'])
                || empty($_POST['categoria'])
            ) {
                $erro = 'Preencha todos os campos obrigatórios.';
            } elseif (strtotime($_POST['inicio']) < time()) {
                $erro = 'A data de início não pode ser anterior à data atual.';
            } elseif (strtotime($_POST['fim']) <= strtotime($_POST['inicio'])) {
                $erro = 'O fim deve ser posterior ao início.';
            } elseif (
                (float) ($_POST['custo'] ?? 0) < 0
                || (int) ($_POST['limite_participantes'] ?? 0) < 0
            ) {
                $erro = 'Custo e limite não podem ser negativos.';
            }

            if (!$erro) {
                $eventoId = Evento::criar($_POST + ['usuario_criador_id' => $id]);
                Historico::adicionar($id, $eventoId, 'evento_criado');
                mensagem('sucesso', 'Evento criado com sucesso.');
                redirecionar('painel.php');
            }
        }

        $this->renderizar('criar-evento', compact('erro', 'dados'));
    }

    public function cancelar(): void
    {
        $usuarioId = $this->exigirLogin();
        $eventoId = (int) ($_POST['evento_id'] ?? 0);

        try {
            Evento::cancelar($eventoId, $usuarioId);
            Historico::adicionar($usuarioId, $eventoId, 'evento_cancelado');
            mensagem('sucesso', 'Evento cancelado com sucesso.');
        } catch (Throwable $erro) {
            mensagem('erro', $erro->getMessage());
        }

        redirecionar('painel.php');
    }
}
