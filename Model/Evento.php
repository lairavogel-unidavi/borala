<?php
declare(strict_types=1);
require_once __DIR__ . '/../Configuracao/Banco.php';

final class Evento
{
    public static function criar(array $dados): int
    {
        $comando = Banco::conexao()->prepare('INSERT INTO eventos (usuario_criador_id, titulo, descricao, inicio, fim, localizacao, endereco, categoria, custo, limite_participantes, exibir_nome_criador) 
                                                   VALUES (:usuario, :titulo, :descricao, :inicio, :fim, :localizacao, :endereco, :categoria, :custo, :limite, :exibir_nome)');
        $comando->execute([':usuario' => $dados['usuario_criador_id'], 
                           ':titulo' => trim($dados['titulo']), 
                           ':descricao' => trim($dados['descricao']), 
                           ':inicio' => $dados['inicio'], 
                           ':fim' => $dados['fim'], 
                           ':localizacao' => trim($dados['localizacao']), 
                           ':endereco' => trim($dados['endereco']), 
                           ':categoria' => trim($dados['categoria']), 
                           ':custo' => $dados['custo'] === '' ? 0 : $dados['custo'], 
                           ':limite' => $dados['limite_participantes'] === '' ? null : $dados['limite_participantes'], 
                           ':exibir_nome' => !empty($dados['exibir_nome_criador']) ? 1 : 0]);
        return (int) Banco::conexao()->lastInsertId();
    }

    public static function listarAtivos(): array
    {
        return Banco::conexao()->query('SELECT e.*, 
                                               u.nome_completo, 
                                               (SELECT COUNT(*) 
                                                  FROM participacoes p 
                                                 WHERE p.evento_id = e.id 
                                                   AND p.status = "confirmada") AS participantes 
                                          FROM eventos e 
                                    INNER JOIN usuarios u ON u.id = e.usuario_criador_id 
                                         WHERE e.status = "ativo" 
                                      ORDER BY e.inicio ASC')->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $comando = Banco::conexao()->prepare('SELECT e.*, 
                                               u.nome_completo, 
                                               (SELECT COUNT(*) 
                                                  FROM participacoes p 
                                                 WHERE p.evento_id = e.id 
                                                   AND p.status = "confirmada") AS participantes 
                                          FROM eventos e 
                                    INNER JOIN usuarios u ON u.id = e.usuario_criador_id 
                                         WHERE e.id = :id');
        $comando->execute([':id' => $id]); return $comando->fetch() ?: null;
    }

    public static function listarDoUsuario(int $usuarioId): array
    {
        $comando = Banco::conexao()->prepare('SELECT e.*, 
                                                     "criador" AS tipo_relacao, 
                                                     NULL AS status_participacao 
                                                FROM eventos e 
                                               WHERE e.usuario_criador_id = :id 
                                               UNION ALL
                                              SELECT e.*, 
                                                     "participante" AS tipo_relacao, 
                                                     p.status AS status_participacao 
                                                FROM eventos e 
                                          INNER JOIN participacoes p ON p.evento_id = e.id 
                                               WHERE p.usuario_id = :id2 
                                            ORDER BY inicio DESC');
        $comando->execute([':id' => $usuarioId, ':id2' => $usuarioId]); return $comando->fetchAll();
    }
}
