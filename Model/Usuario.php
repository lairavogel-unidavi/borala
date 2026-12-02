<?php

declare(strict_types=1);

require_once __DIR__ . '/../Configuracao/Banco.php';

final class Usuario
{
    public static function dataNascimentoValida(string $dataNascimento): bool
    {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dataNascimento);
        $erros = DateTimeImmutable::getLastErrors();

        if (
            $data === false
            || ($erros !== false && ($erros['warning_count'] > 0 || $erros['error_count'] > 0))
        ) {
            return false;
        }

        $hoje = new DateTimeImmutable('today');

        if ($data > $hoje) {
            return false;
        }

        return $data->diff($hoje)->y >= 16;
    }

    public static function criar(array $dados): int
    {
        if (!self::dataNascimentoValida($dados['data_nascimento'])) {
            //InvalidArgumentException é um método nativo do PHP
            throw new InvalidArgumentException(
                'O cadastro é permitido somente para pessoas com 16 anos ou mais.'
            );
        }

        $comando = Banco::conexao()->prepare(
            'INSERT INTO usuarios (nome_completo, data_nascimento, telefone, email, senha, aceitou_termos_em)
             VALUES (:nome, :nascimento, :telefone, :email, :senha, NOW())'
        );
        $comando->execute([
            ':nome' => trim($dados['nome_completo']),
            ':nascimento' => $dados['data_nascimento'],
            ':telefone' => trim($dados['telefone']),
            ':email' => strtolower(trim($dados['email'])),
            ':senha' => password_hash($dados['senha'], PASSWORD_DEFAULT),
        ]);

        return (int) Banco::conexao()->lastInsertId();
    }

    public static function buscarPorEmail(string $email): ?array
    {
        $comando = Banco::conexao()->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $comando->execute([':email' => strtolower(trim($email))]);

        return $comando->fetch() ?: null;
    }

    public static function buscar(int $id): ?array
    {
        $comando = Banco::conexao()->prepare(
            'SELECT * FROM usuarios WHERE id = :id LIMIT 1'
        );
        $comando->execute([':id' => $id]);

        return $comando->fetch() ?: null;
    }
}
