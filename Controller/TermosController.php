<?php
declare(strict_types=1);
require_once __DIR__ . '/Controlador.php';

final class TermosController extends Controlador
{
    public function executar(): void
    {
        $this->renderizar('termos');
    }
}
