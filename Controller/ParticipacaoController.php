<?php
declare(strict_types=1);
require_once __DIR__ . '/Controlador.php'; 
require_once __DIR__ . '/../Model/Evento.php'; 
require_once __DIR__ . '/../Model/Participacao.php'; 
require_once __DIR__ . '/../Model/Historico.php';

final class ParticipacaoController extends Controlador
{
    public function executar(): void 
    { 
        $usuarioId = $this->exigirLogin(); 
        $eventoId = (int)($_GET['id'] ?? 0); 
        $evento = Evento::buscar($eventoId); 
        
        if (!$evento) { 
            mensagem('erro', 'Evento não encontrado.'); 
            redirecionar('painel.php'); 
        } 
        
        try { 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
                if ($_POST['acao'] === 'cancelar') { 
                    Participacao::cancelar($usuarioId, $eventoId); 
                    Historico::adicionar($usuarioId, $eventoId, 'participacao_cancelada'); 
                    mensagem('sucesso', 'Participação cancelada.'); 
                } else { 
                    Participacao::confirmar($usuarioId, $eventoId); 
                    Historico::adicionar($usuarioId, $eventoId, 'participacao_confirmada'); 
                    mensagem('sucesso', 'Participação confirmada.'); 
                } 
                redirecionar('painel.php'); 
            } 
        } catch (Throwable $e) { 
            mensagem('erro', $e->getMessage()); 
            redirecionar('painel.php'); 
        } 
        $this->renderizar('participar', ['evento' => $evento, 'situacao' => Participacao::situacao($usuarioId, $eventoId)]); 
    }
}
