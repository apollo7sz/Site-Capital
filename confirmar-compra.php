<?php
session_start();

if (!isset($_SESSION['discord_user'])) {
    header('Location: loja.php');
    exit;
}

$item   = $_GET['item']   ?? '';
$preco  = floatval($_GET['preco'] ?? 0);
$nome   = $_GET['nome']   ?? 'Item';
$imagem = $_GET['imagem'] ?? '';

if (!$item || $preco <= 0) {
    header('Location: loja.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Compra - Lotus Roleplay</title>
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
        body { background:var(--bg-dark); color:var(--light); font-family:'Segoe UI',sans-serif; text-align:center; padding:2rem; }
        .container { max-width:700px; margin:0 auto; background:var(--card-bg); padding:3rem; border-radius:20px; border:2px solid var(--primary); box-shadow:0 0 40px rgba(0,212,255,0.3); }
        h1 { color:var(--accent); font-size:3rem; margin-bottom:1.5rem; text-shadow:0 0 15px var(--primary); }
        .produto-img { max-width:100%; height:auto; border-radius:16px; margin:2rem 0; border:3px solid var(--primary); box-shadow:0 0 25px rgba(0,212,255,0.4); }
        .preco { font-size:3rem; font-weight:bold; color:#00ffea; margin:1.5rem 0; text-shadow:0 0 10px #00ffea; }
        .quantidade { display:flex; align-items:center; justify-content:center; gap:1.5rem; margin:2rem 0; font-size:1.8rem; }
        .quant-btn { background:var(--primary); color:#000; width:50px; height:50px; border-radius:50%; font-size:2rem; border:none; cursor:pointer; transition:all 0.3s; }
        .quant-btn:hover { background:var(--secondary); transform:scale(1.1); }
        .quant-display { font-size:2.5rem; min-width:80px; }
        .btn { padding:1.2rem 3rem; border-radius:50px; font-size:1.4rem; font-weight:bold; cursor:pointer; border:none; margin:1rem; transition:all 0.4s; }
        .btn-confirm { background:linear-gradient(135deg, #00ff9d, #00d4ff); color:#000; box-shadow:0 5px 20px rgba(0,255,157,0.4); }
        .btn-confirm:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,255,157,0.6); }
        .btn-cancel { background:#444; color:#fff; }
        .btn-cancel:hover { background:#666; }
        .total { font-size:2.2rem; margin:2rem 0; color:#88ffff; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Confirmar Compra</h1>
        
        <img src="<?= htmlspecialchars($imagem) ?>" alt="<?= htmlspecialchars($nome) ?>" class="produto-img">
        
        <h2><?= htmlspecialchars($nome) ?></h2>
        <div class="preco">R$ <?= number_format($preco, 2, ',', '.') ?> <small>cada</small></div>

        <div class="quantidade">
            <button class="quant-btn" onclick="alterarQuant(-1)">-</button>
            <span id="quant" class="quant-display">1</span>
            <button class="quant-btn" onclick="alterarQuant(1)">+</button>
        </div>

        <div class="total">Total: R$ <span id="total"><?= number_format($preco, 2, ',', '.') ?></span></div>

        <form id="formCompra" method="POST" action="comprar.php">
            <input type="hidden" name="item" value="<?= htmlspecialchars($item) ?>">
            <input type="hidden" name="nome" value="<?= htmlspecialchars($nome) ?>">
            <input type="hidden" name="preco_unitario" value="<?= $preco ?>">
            <input type="hidden" name="quantidade" id="quantHidden" value="1">
            <input type="hidden" name="discord_id" value="<?= $_SESSION['discord_user']['id'] ?>">
            <input type="hidden" name="discord_username" value="<?= htmlspecialchars($_SESSION['discord_user']['username']) ?>">
            
            <button type="submit" class="btn btn-confirm"><i class="fas fa-check"></i> Confirmar Compra</button>
            <a href="loja.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancelar</a>
        </form>
    </div>

    <script>
        let quant = 1;
        const precoUnit = <?= $preco ?>;

        function alterarQuant(delta) {
            quant = Math.max(1, quant + delta);
            document.getElementById('quant').textContent = quant;
            document.getElementById('quantHidden').value = quant;
            document.getElementById('total').textContent = (quant * precoUnit).toLocaleString('pt-BR', {minimumFractionDigits:2, maximumFractionDigits:2});
        }
    </script>

</body>
</html>