<?php

declare(strict_types=1);

require_once __DIR__ . '/Controlador.php';
require_once __DIR__ . '/../Model/Usuario.php';

final class CadastroController extends Controlador
{
    public function executar(): void
    {
        $erro = null;
        $dados = $_POST;
        unset($dados['senha']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['nome_completo', 'data_nascimento', 'telefone', 'email', 'senha'] as $campo) {
                if (empty($_POST[$campo])) {
                    $erro = 'Preencha todos os campos.';
                    break;
                }
            }

            if (!$erro && !Usuario::dataNascimentoValida($_POST['data_nascimento'])) {
                $erro = 'O cadastro é permitido somente para pessoas com 16 anos ou mais.';
            }

            if (!$erro && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $erro = 'Informe um e-mail válido.';
            }

            if (!$erro && strlen($_POST['senha']) < 6) {
                $erro = 'A senha deve ter pelo menos 6 caracteres.';
            }

            if (!$erro && empty($_POST['aceite'])) {
                $erro = 'Você precisa aceitar os termos de uso.';
            }

            if (!$erro && Usuario::buscarPorEmail($_POST['email'])) {
                $erro = 'Já existe um cadastro com este e-mail.';
            }

            if (!$erro) {
                Usuario::criar($_POST);
                mensagem('sucesso', 'Cadastro realizado. Faça seu login.');
                redirecionar('login.php');
            }
        }

        $this->renderizar('cadastro', compact('erro', 'dados'));
    }
}
