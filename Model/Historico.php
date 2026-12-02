<?php
declare(strict_types=1);
require_once __DIR__ . '/../Configuracao/Banco.php';

final class Historico
{
    public static function adicionar(int $usuarioId, int $eventoId, string $acao): void
    {
        $comando = Banco::conexao()->prepare(
            'INSERT INTO historico (usuario_id, evento_id, acao)
             VALUES (:usuario, :evento, :acao)'
        );
        $comando->execute([
            ':usuario' => $usuarioId,
            ':evento' => $eventoId,
            ':acao' => $acao,
        ]);
    }

    public static function listarDoUsuario(int $usuarioId): array
    {
        $comando = Banco::conexao()->prepare(
            'SELECT h.*, e.titulo
               FROM historico h
              INNER JOIN eventos e ON e.id = h.evento_id
              WHERE h.usuario_id = :id
              ORDER BY h.criado_em DESC'
        );
        $comando->execute([':id' => $usuarioId]);
        return $comando->fetchAll();
    }
}
