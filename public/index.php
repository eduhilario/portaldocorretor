<?php
session_start();

/**
 * Define ou obtém uma mensagem flash (que só dura uma requisição).
 * @param string $type Tipo da mensagem (ex: 'success', 'danger')
 * @param string $message A mensagem a ser exibida.
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Define o caminho raiz do projeto para facilitar os 'includes'
define('ROOT_PATH', dirname(__DIR__));

// Define o caminho do database.
require_once ROOT_PATH . '/config/database.php';

// Roteamento simples (será melhorado depois)
$url = $_GET['url'] ?? '/';

switch ($url) {
    case '/':
        $pageTitle = 'Página Inicial';
        $contentView = ROOT_PATH . '/app/Views/home.php';
        break;

    // NOVA ROTA (GET): Mostrar o formulário de edição/perfil
    case (strpos($url, 'users/edit/') === 0):
        // Pega o ID da URL (ex: "users/edit/1" -> 1)
        $parts = explode('/', $url);
        $id = end($parts);

        require_once ROOT_PATH . '/app/Controllers/UserController.php';
        $userController = new UserController($pdo);
        
        list($pageTitle, $contentView, $viewData) = $userController->edit($id);
        
        if (is_array($viewData)) {
            extract($viewData);
        }
        break; // Não se esqueça do break


    // NOVA ROTA (POST): Receber os dados do formulário de edição
    case (strpos($url, 'users/update/') === 0):
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $parts = explode('/', $url);
            $id = end($parts);
            
            require_once ROOT_PATH . '/app/Controllers/UserController.php';
            $userController = new UserController($pdo);
            $userController->update($id); // Chama o método que atualiza
        
        } else {
            header('Location: /corretor/users');
        }
        exit;
        
    case 'users':
        require_once ROOT_PATH . '/app/Controllers/UserController.php';
        $userController = new UserController($pdo);

        list($pageTitle, $contentView, $viewData) = $userController->index();

        if (is_array($viewData)) {
            extract($viewData);
        }
        break;

    case 'users/create':
            // Carrega o controlador de usuário
            require_once ROOT_PATH . '/app/Controllers/UserController.php';
            
            // Instancia o controlador (passando a conexão $pdo)
            $userController = new UserController($pdo);
            
            // Chama o método que exibe o formulário
            list($pageTitle, $contentView, $viewData) = $userController->create();
            // Extrai as variáveis (cria a $imobiliarias) para a view usar
            
            if (is_array($viewData)) {
                extract($viewData); 
            }
            break;

    case 'users/store':
        // Apenas permite requisições POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Garante que o controlador está carregado
            require_once ROOT_PATH . '/app/Controllers/UserController.php';
            
            $userController = new UserController($pdo);
            $userController->store(); // Chama o método que salva
        
        } else {
            // Se alguém tentar acessar /users/store via GET, redireciona
            header('Location: /corretor/users/create');
        }
        exit; // Para a execução aqui


    case (strpos($url, 'api/gerentes') === 0):
            // Garante que o controlador está carregado
            require_once ROOT_PATH . '/app/Controllers/UserController.php';
            
            // Precisamos criar o método 'getGerentes' no UserController
            if (!method_exists('UserController', 'getGerentes')) {
                // Lida com o erro (API não encontrada)
                header("HTTP/1.1 404 Not Found");
                exit;
            }
            
            $userController = new UserController($pdo);
            $userController->getGerentes(); // Este método cuidará de tudo
            exit; // A API para aqui. Não carrega o HTML.

    // TODO: Adicionar a rota /users/create aqui depois

    default:
        $pageTitle = 'Página Não Encontrada';
        $contentView = ROOT_PATH . '/app/Views/404.php';
        break;
}


// Carrega o layout principal, que por sua vez "inclui" o $contentView
include ROOT_PATH . '/app/Views/layouts/main.php';

?>