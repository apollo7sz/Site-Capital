<?php session_start(); // Opcional, se quiser mostrar o user logado aqui também ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conexão - Tzune RPG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Copie o mesmo :root e estilos da loja.php aqui pra ficar igual */
        :root { --primary: #1a8d1a; --secondary: #25c425; --dark: #0a550a; --light: #e0ffe0; --accent: #25c425; --bg-dark: #0f0f0f; --card-bg: #1a1a1a; }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
        body { background:var(--bg-dark); color:#fff; line-height:1.6; }
        header { background:linear-gradient(135deg, var(--dark), var(--primary)); padding:1rem; box-shadow:0 4px 12px rgba(0,0,0,0.5); position:sticky; top:0; z-index:100; }
        .container { width:90%; max-width:1200px; margin:0 auto; }
        .header-content { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
        .logo { font-size:2.2rem; font-weight:bold; color:white; }
        .logo span { color:var(--accent); }
        .user-info { font-size:1.1rem; color:#ddd; }
        .user-info strong { color:var(--accent); }
        .discord-btn { background:#5865F2; color:white; padding:0.8rem 1.5rem; border-radius:50px; text-decoration:none; font-weight:bold; }
        .discord-btn:hover { background:#4752C4; }
        .user-avatar { width:32px; height:32px; border-radius:50%; vertical-align:middle; margin-right:8px; }
        .section { padding:5rem 0; text-align:center; }
        .section h1 { font-size:3.5rem; margin-bottom:1.5rem; }
        .ip-box { background:var(--card-bg); padding:2rem; border-radius:12px; margin:2rem auto; max-width:600px; border:2px solid var(--primary); }
        .ip-box h2 { font-size:2.5rem; color:var(--accent); margin-bottom:1rem; }
        .ip-box p { font-size:1.8rem; margin:1rem 0; }
        .btn { background:linear-gradient(135deg, var(--primary), var(--secondary)); color:white; padding:1rem 2rem; border-radius:50px; text-decoration:none; font-weight:bold; display:inline-block; margin:1rem; transition:all 0.3s; }
        .btn:hover { transform:translateY(-3px); box-shadow:0 10px 20px rgba(37,196,37,0.4); }
        footer { background:#0a0a0a; padding:3rem 0; text-align:center; border-top:1px solid #222; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">TZUNE <span>RPG</span></div>
                <div class="user-info">
                    <?php
                    if (isset($_SESSION['discord_user'])) {
                        $user = $_SESSION['discord_user'];
                        $avatar_url = $user['avatar'] ? "https://cdn.discordapp.com/avatars/{$user['id']}/{$user['avatar']}.png?size=32" : "https://cdn.discordapp.com/embed/avatars/0.png";
                        echo "<img src='$avatar_url' alt='Avatar' class='user-avatar'> Bem-vindo, <strong>{$user['username']}</strong>";
                    } else {
                        echo "<a href='loja.php' class='discord-btn'><i class='fab fa-discord'></i> Entrar</a>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <h1>Conecte-se Agora!</h1>
            <div class="ip-box">
                <h2>IP do Servidor</h2>
                <p><strong>190.102.42.40:7793</strong></p>
                <p>Use no SA-MP ou Open.MP Launcher</p>
            </div>
            <a href="https://play.google.com/store/apps/details?id=ru.unisamp_mobile.launcher" class="btn" target="_blank"><i class="fas fa-download"></i> Baixar Launcher Android</a>
            <a href="https://discord.gg/B2fEA3R9r9" class="btn" target="_blank"><i class="fab fa-discord"></i> Entrar no Discord</a>
            <p style="margin-top:2rem; color:#aaa;">Dica: Certifique-se de ler as regras no Discord antes de conectar!</p>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>© 2025 Tzune RPG. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>