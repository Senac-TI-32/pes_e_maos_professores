<?php


// Carregar o Model e o Controller para podermos usá-los
require __DIR__ . '/app/Models/Site.php';
require __DIR__ . '/app/Controllers/SiteController.php';

require __DIR__ . '/app/Models/Conexao.php';
require __DIR__ . '/app/Models/Mensagem.php';
require __DIR__ . '/app/Services/Email.php';
require __DIR__ . '/app/Controllers/ContatoController.php';


$pagina = $_GET['pagina'] ?? 'home';


$controller = new SiteController();

switch ($pagina) {
    case 'home':
        $controller->home();
        break;
    case 'contato':
        $controller->contato();
        break;
        
    case 'enviar':
        (new ContatoController())->enviar();
        break;

    default:
        $controller->naoEncontrada();
        break;
}
