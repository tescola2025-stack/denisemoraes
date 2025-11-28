<?php
// Permitir requisições de qualquer origem (CORS)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Se for requisição OPTIONS, retornar sucesso
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_documentos');
define('DB_CHARSET', 'utf8');

// Função para conectar ao banco de dados
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Erro de conexão com o banco de dados',
            'details' => $e->getMessage()
        ]);
        exit;
    }
}

// Função para enviar resposta JSON
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Função para validar dados obrigatórios
function validateRequired($data, $fields) {
    $missing = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $missing[] = $field;
        }
    }
    return $missing;
}
?>

<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

try {
    switch($method) {
        case 'POST':
            // CADASTRAR NOVO USUÁRIO
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            // Validar campos obrigatórios
            $required = ['id', 'nome', 'email', 'telefone', 'data_nascimento', 'senha'];
            $missing = validateRequired($data, $required);
            
            if (!empty($missing)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Campos obrigatórios faltando: ' . implode(', ', $missing)
                ], 400);
            }
            
            // Verificar se email já existe
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
            $stmt->execute([':email' => $data['email']]);
            
            if ($stmt->fetch()) {
                sendResponse([
                    'success' => false,
                    'error' => 'Este e-mail já está cadastrado!'
                ], 400);
            }
            
            // Verificar se ID já existe
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE id = :id");
            $stmt->execute([':id' => $data['id']]);
            
            if ($stmt->fetch()) {
                sendResponse([
                    'success' => false,
                    'error' => 'Este ID de usuário já existe!'
                ], 400);
            }
            
            // Criptografar senha
            $senhaHash = password_hash($data['senha'], PASSWORD_BCRYPT);
            
            // Inserir usuário
            $stmt = $conn->prepare("
                INSERT INTO usuarios (id, nome, email, telefone, data_nascimento, senha) 
                VALUES (:id, :nome, :email, :telefone, :data_nascimento, :senha)
            ");
            
            $stmt->execute([
                ':id' => $data['id'],
                ':nome' => $data['nome'],
                ':email' => $data['email'],
                ':telefone' => $data['telefone'],
                ':data_nascimento' => $data['data_nascimento'],
                ':senha' => $senhaHash
            ]);
            
            sendResponse([
                'success' => true,
                'message' => 'Usuário cadastrado com sucesso!',
                'user_id' => $data['id']
            ], 201);
            break;
            
        case 'GET':
            if (isset($_GET['action']) && $_GET['action'] === 'login') {
                // FAZER LOGIN
                $userId = $_GET['userId'] ?? '';
                $senha = $_GET['senha'] ?? '';
                
                if (empty($userId) || empty($senha)) {
                    sendResponse([
                        'success' => false,
                        'error' => 'ID de usuário e senha são obrigatórios'
                    ], 400);
                }
                
                $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = :id");
                $stmt->execute([':id' => $userId]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($senha, $user['senha'])) {
                    // Remover senha da resposta
                    unset($user['senha']);
                    
                    sendResponse([
                        'success' => true,
                        'message' => 'Login realizado com sucesso!',
                        'user' => $user
                    ]);
                } else {
                    sendResponse([
                        'success' => false,
                        'error' => 'ID de usuário ou senha incorretos'
                    ], 401);
                }
                
            } elseif (isset($_GET['id'])) {
                // BUSCAR USUÁRIO POR ID
                $stmt = $conn->prepare("SELECT id, nome, email, telefone, data_nascimento, criado_em FROM usuarios WHERE id = :id");
                $stmt->execute([':id' => $_GET['id']]);
                $user = $stmt->fetch();
                
                if ($user) {
                    sendResponse([
                        'success' => true,
                        'user' => $user
                    ]);
                } else {
                    sendResponse([
                        'success' => false,
                        'error' => 'Usuário não encontrado'
                    ], 404);
                }
                
            } else {
                // LISTAR TODOS OS USUÁRIOS
                $stmt = $conn->query("
                    SELECT id, nome, email, telefone, criado_em 
                    FROM usuarios 
                    ORDER BY criado_em DESC
                ");
                $users = $stmt->fetchAll();
                
                sendResponse([
                    'success' => true,
                    'users' => $users
                ]);
            }
            break;
            
        case 'PUT':
            // ATUALIZAR USUÁRIO
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!isset($data['id'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'ID do usuário é obrigatório'
                ], 400);
            }
            
            $updates = [];
            $params = [':id' => $data['id']];
            
            if (isset($data['nome'])) {
                $updates[] = "nome = :nome";
                $params[':nome'] = $data['nome'];
            }
            if (isset($data['email'])) {
                $updates[] = "email = :email";
                $params[':email'] = $data['email'];
            }
            if (isset($data['telefone'])) {
                $updates[] = "telefone = :telefone";
                $params[':telefone'] = $data['telefone'];
            }
            if (isset($data['senha'])) {
                $updates[] = "senha = :senha";
                $params[':senha'] = password_hash($data['senha'], PASSWORD_BCRYPT);
            }
            
            if (empty($updates)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Nenhum campo para atualizar'
                ], 400);
            }
            
            $sql = "UPDATE usuarios SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            sendResponse([
                'success' => true,
                'message' => 'Usuário atualizado com sucesso!'
            ]);
            break;
            
        case 'DELETE':
            // DELETAR USUÁRIO
            if (!isset($_GET['id'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'ID do usuário é obrigatório'
                ], 400);
            }
            
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->execute([':id' => $_GET['id']]);
            
            sendResponse([
                'success' => true,
                'message' => 'Usuário deletado com sucesso!'
            ]);
            break;
            
        default:
            sendResponse([
                'success' => false,
                'error' => 'Método não permitido'
            ], 405);
    }
    
} catch (PDOException $e) {
    sendResponse([
        'success' => false,
        'error' => 'Erro no banco de dados',
        'details' => $e->getMessage()
    ], 500);
}
?>

<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

try {
    switch($method) {
        case 'POST':
            // CRIAR NOVO DOCUMENTO
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            // Validar campos obrigatórios
            $required = ['id', 'user_id', 'user_name', 'user_email', 'document_type', 
                        'request_type', 'protocol', 'request_date', 'status', 'justification'];
            $missing = validateRequired($data, $required);
            
            if (!empty($missing)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Campos obrigatórios faltando: ' . implode(', ', $missing)
                ], 400);
            }
            
            // Verificar se protocolo já existe
            $stmt = $conn->prepare("SELECT id FROM documentos WHERE protocol = :protocol");
            $stmt->execute([':protocol' => $data['protocol']]);
            
            if ($stmt->fetch()) {
                sendResponse([
                    'success' => false,
                    'error' => 'Protocolo já existe!'
                ], 400);
            }
            
            // Inserir documento
            $stmt = $conn->prepare("
                INSERT INTO documentos (
                    id, user_id, user_name, user_email, document_type, 
                    request_type, protocol, request_date, status, urgency, 
                    justification, completion_date, admin_notes, priority
                ) VALUES (
                    :id, :user_id, :user_name, :user_email, :document_type,
                    :request_type, :protocol, :request_date, :status, :urgency,
                    :justification, :completion_date, :admin_notes, :priority
                )
            ");
            
            $stmt->execute([
                ':id' => $data['id'],
                ':user_id' => $data['user_id'],
                ':user_name' => $data['user_name'],
                ':user_email' => $data['user_email'],
                ':document_type' => $data['document_type'],
                ':request_type' => $data['request_type'],
                ':protocol' => $data['protocol'],
                ':request_date' => $data['request_date'],
                ':status' => $data['status'],
                ':urgency' => $data['urgency'] ?? 'normal',
                ':justification' => $data['justification'],
                ':completion_date' => $data['completion_date'] ?? '',
                ':admin_notes' => $data['admin_notes'] ?? '',
                ':priority' => $data['priority'] ?? 'normal'
            ]);
            
            sendResponse([
                'success' => true,
                'message' => 'Documento criado com sucesso!',
                'protocol' => $data['protocol']
            ], 201);
            break;
            
        case 'GET':
            if (isset($_GET['user_id'])) {
                // LISTAR DOCUMENTOS DE UM USUÁRIO
                $stmt = $conn->prepare("
                    SELECT * FROM documentos 
                    WHERE user_id = :user_id 
                    ORDER BY created_at DESC
                ");
                $stmt->execute([':user_id' => $_GET['user_id']]);
                
            } elseif (isset($_GET['id'])) {
                // BUSCAR DOCUMENTO POR ID
                $stmt = $conn->prepare("SELECT * FROM documentos WHERE id = :id");
                $stmt->execute([':id' => $_GET['id']]);
                $doc = $stmt->fetch();
                
                if ($doc) {
                    sendResponse([
                        'success' => true,
                        'document' => $doc
                    ]);
                } else {
                    sendResponse([
                        'success' => false,
                        'error' => 'Documento não encontrado'
                    ], 404);
                }
                return;
                
            } else {
                // LISTAR TODOS OS DOCUMENTOS (para admin)
                $stmt = $conn->query("
                    SELECT * FROM documentos 
                    ORDER BY created_at DESC
                ");
            }
            
            $docs = $stmt->fetchAll();
            
            sendResponse([
                'success' => true,
                'documents' => $docs
            ]);
            break;
            
        case 'PUT':
            // ATUALIZAR DOCUMENTO
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!isset($data['id'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'ID do documento é obrigatório'
                ], 400);
            }
            
            $updates = [];
            $params = [':id' => $data['id']];
            
            if (isset($data['status'])) {
                $updates[] = "status = :status";
                $params[':status'] = $data['status'];
            }
            if (isset($data['priority'])) {
                $updates[] = "priority = :priority";
                $params[':priority'] = $data['priority'];
            }
            if (isset($data['completion_date'])) {
                $updates[] = "completion_date = :completion_date";
                $params[':completion_date'] = $data['completion_date'];
            }
            if (isset($data['admin_notes'])) {
                $updates[] = "admin_notes = :admin_notes";
                $params[':admin_notes'] = $data['admin_notes'];
            }
            
            if (empty($updates)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Nenhum campo para atualizar'
                ], 400);
            }
            
            $sql = "UPDATE documentos SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            sendResponse([
                'success' => true,
                'message' => 'Documento atualizado com sucesso!'
            ]);
            break;
            
        case 'DELETE':
            // DELETAR DOCUMENTO
            if (!isset($_GET['id'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'ID do documento é obrigatório'
                ], 400);
            }
            
            $stmt = $conn->prepare("DELETE FROM documentos WHERE id = :id");
            $stmt->execute([':id' => $_GET['id']]);
            
            sendResponse([
                'success' => true,
                'message' => 'Documento deletado com sucesso!'
            ]);
            break;
            
        default:
            sendResponse([
                'success' => false,
                'error' => 'Método não permitido'
            ], 405);
    }
    
} catch (PDOException $e) {
    sendResponse([
        'success' => false,
        'error' => 'Erro no banco de dados',
        'details' => $e->getMessage()
    ], 500);
}
?>