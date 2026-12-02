<?php
declare(strict_types=1);
require_once __DIR__ . '/Controlador.php'; 
require_once __DIR__ . '/../Model/Usuario.php';

final class LoginController extends Controlador
{
    public function executar(): void 
    { 
        if (isset($_SESSION['usuario_id'])) 
            redirecionar('painel.php'); 
        
        $erro = null; 
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
            $usuario = Usuario::buscarPorEmail($_POST['email'] ?? ''); 
            if ($usuario && password_verify($_POST['senha'] ?? '', $usuario['senha']) && ($_POST['data_nascimento'] ?? '') === $usuario['data_nascimento']) { 
                session_regenerate_id(true); 
                $_SESSION['usuario_id'] = (int)$usuario['id']; 
                redirecionar('painel.php'); 
            }

            $erro = 'E-mail, senha ou data de nascimento inválidos.'; 
        } 
        
        $this->renderizar('login', compact('erro')); 
    }
}
