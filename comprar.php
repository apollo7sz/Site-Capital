<?php
session_start();

// Verifica se veio do form de confirmação
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loja.php');
    exit;
}

$discord_id       = $_POST['discord_id']       ?? '';
$discord_username = $_POST['discord_username'] ?? 'Desconhecido';
$item_key         = $_POST['item']             ?? '';
$nome_item        = $_POST['nome']             ?? 'Item Desconhecido';
$preco_unitario   = floatval($_POST['preco_unitario'] ?? 0);
$quantidade       = intval($_POST['quantidade'] ?? 1);
$total            = $preco_unitario * $quantidade;

// Conexão ao MySQL local (localhost)
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=s59972_lotusdb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar no MySQL: " . $e->getMessage());
}

// Mapeamento completo dos itens da loja (chave → tipo + modelo SA-MP)
$item_map = [
    // Casas Mapeadas (usando modelo placeholder ou ajuste se tiver tabela própria)
    'casa_mapeada_azul' => ['tipo' => 'veiculo', 'modelo' => 400, 'nome' => 'Casa Mapeada Azul'], // Exemplo

    // Carros
    'sultan'    => ['tipo' => 'veiculo', 'modelo' => 560],
    'infernus'  => ['tipo' => 'veiculo', 'modelo' => 411],
    'elegy'     => ['tipo' => 'veiculo', 'modelo' => 562],
    'cheetah'   => ['tipo' => 'veiculo', 'modelo' => 415],

    // Motos
    'nrg500'    => ['tipo' => 'veiculo', 'modelo' => 522],
    'sanchez'   => ['tipo' => 'veiculo', 'modelo' => 468],
    'fcr900'    => ['tipo' => 'veiculo', 'modelo' => 521],
    'bf400'     => ['tipo' => 'veiculo', 'modelo' => 581],

    // Aviões / Helicópteros
    'hunter'     => ['tipo' => 'veiculo', 'modelo' => 425],
    'leviathan'  => ['tipo' => 'veiculo', 'modelo' => 417],
    'hydra'      => ['tipo' => 'veiculo', 'modelo' => 520],
    'shamal'     => ['tipo' => 'veiculo', 'modelo' => 487],
];

// Verifica se o item existe
if (!isset($item_map[$item_key])) {
    $mensagem_entrega = "Erro: Item inválido ($item_key). Contate o suporte.";
} else {
    $item_data = $item_map[$item_key];
    $tipo      = $item_data['tipo'];
    $modelo    = $item_data['modelo'];

    try {
        // Entrega o item
        if ($tipo === 'veiculo') {
            $stmt = $pdo->prepare("
                INSERT INTO veiculos (dono_id, modelo, x, y, z, a)
                SELECT id, :modelo, 0.0, 0.0, 0.0, 0.0 
                FROM contas 
                WHERE discord_id = :discord_id
            ");
            for ($i = 0; $i < $quantidade; $i++) {
                $stmt->execute([
                    ':modelo'     => $modelo,
                    ':discord_id' => $discord_id
                ]);
            }
        }

        $mensagem_entrega = "Item entregue com sucesso! Aguarde sincronização no servidor (até 1 hora).";
    } catch (Exception $e) {
        $mensagem_entrega = "Erro ao entregar item: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Confirmada - Lotus Roleplay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #00d4ff;
            --secondary: #00f0ff;
            --dark: #001f2e;
            --light: #e0ffff;
            --accent: #00f0ff;
            --bg-dark: #0a1a22;
            --card-bg: #112a38;
        }
        
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
        
        body { background:var(--bg-dark); color:var(--light); line-height:1.6; padding:2rem; }
        
        header {
            background:linear-gradient(135deg, var(--dark), var(--primary));
            padding:1.5rem;
            box-shadow:0 4px 20px rgba(0,212,255,0.2);
            text-align:center;
            margin-bottom:3rem;
        }
        
        .logo { font-size:2.8rem; font-weight:bold; color:white; text-shadow:0 0 15px var(--primary); }
        .logo span { color:var(--accent); }
        
        .container { max-width:800px; margin:0 auto; background:var(--card-bg); padding:3rem; border-radius:20px; border:2px solid var(--primary); box-shadow:0 0 40px rgba(0,212,255,0.3); }
        
        h1 { font-size:3.5rem; color:var(--accent); margin-bottom:1.5rem; text-shadow:0 0 15px var(--primary); text-align:center; }
        
        .mensagem-sucesso { text-align:center; font-size:1.8rem; color:#00ffea; margin:2rem 0; text-shadow:0 0 10px #00ffea; }
        .mensagem-erro { text-align:center; font-size:1.6rem; color:#ff6b6b; margin:2rem 0; }
        
        .prazo { font-size:1.4rem; color:#b0ffff; margin:2rem 0; text-align:center; font-style:italic; }
        
        .comprovante { background:#001f2e; padding:2rem; border-radius:16px; margin:2rem 0; box-shadow:0 0 20px rgba(0,212,255,0.2); }
        .comprovante h2 { font-size:2rem; color:var(--light); margin-bottom:1.5rem; text-align:center; }
        .comprovante p { font-size:1.4rem; margin:1rem 0; display:flex; justify-content:space-between; border-bottom:1px solid #00d4ff; padding-bottom:1rem; }
        .comprovante p strong { color:var(--accent); }
        .comprovante .total { font-size:1.8rem; font-weight:bold; color:#00ffea; margin-top:2rem; border-top:2px solid var(--primary); padding-top:1rem; }
        
        .btn { padding:1.2rem 3rem; border-radius:50px; font-size:1.4rem; font-weight:bold; cursor:pointer; border:none; margin:1rem; transition:all 0.4s; display:inline-block; text-decoration:none; }
        .btn-suporte { background:linear-gradient(135deg, #5865F2, #4752C4); color:white; box-shadow:0 5px 20px rgba(88,101,242,0.4); }
        .btn-suporte:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(88,101,242,0.6); }
        .btn-voltar { background:#444; color:#fff; }
        .btn-voltar:hover { background:#666; }
        
        footer { text-align:center; color:#88ffff; margin-top:4rem; font-size:1.2rem; }
        
        @media (max-width:768px) {
            .container { padding:2rem; }
            h1 { font-size:2.8rem; }
            .mensagem-sucesso { font-size:1.5rem; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">LOTUS <span>ROLEPLAY</span></div>
    </header>

    <div class="container">
        <h1>Compra Confirmada!</h1>
        
        <p class="mensagem-sucesso">Obrigado pela sua compra, <?= htmlspecialchars($discord_username) ?>! Seu pedido foi recebido com sucesso.</p>
        
        <?php if (isset($mensagem_entrega)): ?>
            <p class="<?= strpos($mensagem_entrega, 'sucesso') !== false ? 'mensagem-sucesso' : 'mensagem-erro' ?>">
                <?= htmlspecialchars($mensagem_entrega) ?>
            </p>
        <?php endif; ?>
        
        <div class="prazo">Aguarde até 1 hora para a sincronização completa no servidor. Caso demore mais, entre em contato com o suporte.</div>
        
        <div class="comprovante">
            <h2>Comprovante do Pedido</h2>
            <p>Item: <strong><?= htmlspecialchars($nome_item) ?></strong></p>
            <p>Quantidade: <strong><?= $quantidade ?></strong></p>
            <p>Preço Unitário: <strong>R$ <?= number_format($preco_unitario, 2, ',', '.') ?></strong></p>
            <p class="total">Total: <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></p>
            <p>Discord ID: <strong><?= htmlspecialchars($discord_id) ?></strong></p>
        </div>
        
        <a href="https://discord.gg/mVdBSJrqBT" class="btn btn-suporte" target="_blank"><i class="fab fa-discord"></i> Suporte no Discord</a>
        <a href="loja.php" class="btn btn-voltar"><i class="fas fa-arrow-left"></i> Voltar para Loja</a>
    </div>

    <footer>
        <p>© 2025 Lotus Roleplay - Loja Oficial. Todos os direitos reservados.</p>
    </footer>

</body>
</html>