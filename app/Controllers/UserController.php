<?php

class UserController
{
    // Propriedade para guardar a conexão com o banco
    private $pdo;

    // O Construtor recebe a conexão $pdo e a armazena
    public function __construct($pdo_connection)
    {
        $this->pdo = $pdo_connection;
    }

    public function index()
    {
        // 1. Pega o filtro da URL (se existir)
        $filtro_tipo = $_GET['tipo'] ?? '';

        // 2. Prepara a consulta SQL
        // 'u' é o alias para o usuário
        // 'i' é o alias para a tabela imobiliarias
        // 'g' é o alias para o gerente (um JOIN na própria tabela users)
        $sql = "SELECT 
                    u.id, u.nome_completo, u.telefone, u.tipo, u.last_login,
                    i.nome AS imobiliaria_nome,
                    g.nome_completo AS gerente_nome
                FROM 
                    users AS u
                LEFT JOIN 
                    imobiliarias AS i ON u.imobiliaria_id = i.id
                LEFT JOIN 
                    users AS g ON u.gerente_id = g.id";

        $params = [];

        // 3. Adiciona o filtro (WHERE) se ele foi enviado
        if (!empty($filtro_tipo)) {
            $sql .= " WHERE u.tipo = ?";
            $params[] = $filtro_tipo;
        }

        $sql .= " ORDER BY u.nome_completo";

        // 4. Executa a consulta
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 5. Define os dados para a View
        $pageTitle = 'Lista de Usuários';
        $contentView = ROOT_PATH . '/app/Views/users/index.php';

        // Enviamos a lista de usuários E o filtro atual para a view
        $viewData = [
            'users' => $users,
            'filtro_tipo' => $filtro_tipo 
        ];

        return [$pageTitle, $contentView, $viewData];
    }

    /**
     * Exibe o formulário de criação de usuário.
     * (Por enquanto, não precisa do banco de dados)
     */
    public function create()
    {
        // BUSCAR AS IMOBILIÁRIAS NO BANCO
        $stmt = $this->pdo->query("SELECT id, nome FROM imobiliarias ORDER BY nome");
        $imobiliarias = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pageTitle = 'Cadastrar Novo Usuário';

        // Define a view que deve ser carregada
        $contentView = ROOT_PATH . '/app/Views/users/create.php';

        // Retorna os dados para o index.php
        return [$pageTitle, $contentView, ['imobiliarias' => $imobiliarias]];
    }

    public function store()
    {
        // 1. CAPTURAR OS DADOS DO FORMULÁRIO
        $nome = $_POST['nome_completo'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $telefoneInput = $_POST['telefone'];
        $creci = $_POST['creci'] ?? null; // Opcional
        $tipo = $_POST['tipo'];
        
        $telefone = preg_replace('/[^0-9\+]/', '', $telefoneInput);

        // Converte strings vazias para NULL para o banco
        $imobiliaria_id = !empty($_POST['imobiliaria_id']) ? $_POST['imobiliaria_id'] : null;
        $gerente_id = !empty($_POST['gerente_id']) ? $_POST['gerente_id'] : null;

        
        // 2. HASH DA SENHA (NUNCA SALVE SENHA EM TEXTO PURO!)
        // Isso é crucial para a segurança.
        $hashedPassword = password_hash($senha, PASSWORD_DEFAULT);

        
        // 3. PROCESSAR O UPLOAD DA FOTO (se enviada)
        $fotoPath = null; // Caminho padrão (sem foto)
        
        // Verifica se o arquivo foi enviado e se não houve erro
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            
            $uploadDir = ROOT_PATH . '/public/img/uploads/';
            
            // Gera um nome único para o arquivo para evitar sobreposições
            $fileName = uniqid() . '-' . basename($_FILES['foto']['name']);
            $targetPath = $uploadDir . $fileName;

            // Tenta mover o arquivo temporário para o destino final
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetPath)) {
                // Salva apenas o caminho relativo para o banco
                $fotoPath = '/img/uploads/' . $fileName;
            } else {
                // ERRO NO UPLOAD: Define o flash e redireciona de volta
                setFlash('danger', 'Erro ao processar o upload da foto.');
                header('Location: /corretor/users/create');
                exit;
            }
        }


        // 4. INSERIR NO BANCO DE DADOS (com Prepared Statements)
        try {
            $sql = "INSERT INTO users 
                        (nome_completo, email, senha, telefone, creci, tipo, imobiliaria_id, gerente_id, foto) 
                    VALUES 
                        (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->execute([
                $nome,
                $email,
                $hashedPassword,
                $telefone,
                $creci,
                $tipo,
                $imobiliaria_id,
                $gerente_id,
                $fotoPath
            ]);

        } catch (\PDOException $e) {
            // (GOAL 1) PEGA O ERRO DE EMAIL DUPLICADO

            // Código 23000 é 'Integrity constraint violation'
            // Sub-código 1062 é 'Duplicate entry'
            if ($e->getCode() == 23000 && str_contains($e->getMessage(), '1062')) {

                // Define a mensagem flash de erro
                setFlash('danger', 'O e-mail informado já está cadastrado. Tente outro.');

                // Redireciona DE VOLTA para o formulário
                header('Location: /corretor/users/create');

            } else {
                // Outro erro de SQL
                setFlash('danger', 'Erro de banco de dados: ' . $e->getMessage());
                header('Location: /corretor/users/create');
            }
        exit; // Para a execução após o redirecionamento
        }

        
        // 5. REDIRECIONAR DE VOLTA
        // Padrão Post-Redirect-Get (PRG)
        // Isso previne reenvios do formulário se o usuário atualizar a página.
        // Vamos redirecionar para a home por enquanto.
        setFlash('success', 'Usuário salvo com sucesso!');
        header('Location: /corretor/users');
        exit;
    }

    public function getGerentes()
    {
        // Pega o ID da URL (?imobiliaria_id=X)
        $imobiliaria_id = $_GET['imobiliaria_id'] ?? 0;

        if ($imobiliaria_id > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT id, nome_completo FROM users 
                 WHERE tipo = 'gerente' AND imobiliaria_id = ?"
            );
            $stmt->execute([$imobiliaria_id]);
            $gerentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $gerentes = [];
        }

        // Define o cabeçalho como JSON e imprime o resultado
        header('Content-Type: application/json');
        echo json_encode($gerentes);
    }

    /**
     * TODO: Método store()
     * (Este método receberá os dados do POST do formulário)
     */
}

?>