<?php
declare(strict_types=1);
require_once __DIR__ . '/../Configuracao/Banco.php';

final class Participacao
{
    public static function situacao(int $usuarioId, int $eventoId): ?string 
    { 
        $c = Banco::conexao()->prepare('SELECT status 
                                          FROM participacoes 
                                         WHERE usuario_id = :usuario 
                                           AND evento_id = :evento 
                                         LIMIT 1'); 
        $c->execute([':usuario' => $usuarioId, ':evento' => $eventoId]); 
        
        $r = $c->fetchColumn(); 

        return $r === false ? null : (string)$r; 
    }

    public static function confirmar(int $usuarioId, int $eventoId): void
    {
        $c = Banco::conexao()->prepare('SELECT limite_participantes, 
                                               status, 
                                               (SELECT COUNT(*) 
                                                  FROM participacoes 
                                                 WHERE evento_id = :evento_id 
                                                   AND status = "confirmada") AS total 
                                          FROM eventos WHERE id = :id');

        $c->execute([':evento_id' => $eventoId, ':id' => $eventoId]); 
        $evento = $c->fetch();

        if (!$evento || $evento['status'] !== 'ativo') 
            throw new RuntimeException('Evento indisponível.');

        if ($evento['limite_participantes'] !== null && $evento['total'] >= $evento['limite_participantes']) 
            throw new RuntimeException('O limite de participantes foi atingido.');
        
        $c = Banco::conexao()->prepare('INSERT INTO participacoes (usuario_id, evento_id, status) 
                                             VALUES (:usuario, :evento, "confirmada") 
                                                 ON DUPLICATE KEY UPDATE status = "confirmada", atualizado_em = NOW()'); 
                                        $c->execute([':usuario' => $usuarioId, ':evento' => $eventoId]);
    }

    public static function cancelar(int $usuarioId, int $eventoId): void 
    { 
        $c = Banco::conexao()->prepare('UPDATE participacoes 
                                           SET status = "cancelada", atualizado_em = NOW() 
                                         WHERE usuario_id = :usuario AND evento_id = :evento'); 
        $c->execute([':usuario' => $usuarioId, ':evento' => $eventoId]); 
    }
}
