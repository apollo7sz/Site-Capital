<?php
header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['discord_user'])) {
    echo json_encode(['success' => false, 'message' => 'Sessão Discord expirada. Faça login novamente.']);
    exit;
}

$discord_id_logado = $_SESSION['discord_user']['id'];

$nick = $_POST['nick'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($nick) || empty($senha)) {
    echo json_encode(['success' => false, 'message' => 'Preencha nick e senha.']);
    exit;
}

try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=s59972_lotusdb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT id, senha, discord_id FROM contas WHERE nome = ?");
    $stmt->execute([$nick]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Conta não encontrada.']);
        exit;
    }

    // Verifica senha (se você usar hash na gamemode, mude para password_verify)
    if ($user['senha'] !== $senha) {
        echo json_encode(['success' => false, 'message' => 'Senha incorreta.']);
        exit;
    }

    // Verifica se o Discord ID da conta bate com o logado
    if (empty($user['discord_id']) || $user['discord_id'] !== $discord_id_logado) {
        echo json_encode(['success' => false, 'message' => 'Esta conta não está vinculada ao seu Discord atual.']);
        exit;
    }

    // Tudo certo!
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro no servidor. Tente novamente mais tarde.']);
}
?>