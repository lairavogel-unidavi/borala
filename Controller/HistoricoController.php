<?php
declare(strict_types=1);
require_once __DIR__ . '/Controlador.php'; 
require_once __DIR__ . '/../Model/Evento.php'; 
require_once __DIR__ . '/../Model/Historico.php';

final class HistoricoController extends Controlador
{
    public function executar(): void 
    { 
        $id = $this->exigirLogin(); 
        $this->renderizar('historico', ['eventos' => Evento::listarDoUsuario($id), 'historico' => Historico::listarDoUsuario($id)]); 
    }
}
