<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja - Lotus Roleplay</title>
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
        
        body { background:var(--bg-dark); color:#fff; line-height:1.6; }
        
        header {
            background:linear-gradient(135deg, var(--dark), var(--primary));
            padding:1rem;
            box-shadow:0 4px 20px rgba(0,212,255,0.2);
            position:sticky; top:0; z-index:100;
        }
        
        .container { width:90%; max-width:1400px; margin:0 auto; }
        
        .header-content { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
        
        .logo { font-size:2.4rem; font-weight:bold; color:white; text-shadow:0 0 10px var(--primary); }
        .logo span { color:var(--accent); }
        
        .user-info { font-size:1.1rem; color:#e0ffff; display:flex; align-items:center; gap:0.8rem; flex-wrap:wrap; }
        .user-info strong { color:var(--accent); }
        
        .discord-btn {
            background:#5865F2; color:white; padding:0.7rem 1.3rem;
            border-radius:50px; text-decoration:none; font-weight:bold; font-size:0.95rem;
        }
        .discord-btn:hover { background:#4752C4; transform:translateY(-2px); }
        
        .user-avatar { width:32px; height:32px; border-radius:50%; vertical-align:middle; }
        
        .logout-btn {
            color: #ff9999;
            font-size: 0.9rem;
            text-decoration: none;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .logout-btn:hover { background: rgba(255, 153, 153, 0.15); color: #ffcccc; }
        
        .store-title { text-align:center; padding:4rem 0 2rem; }
        .store-title h1 { font-size:3.8rem; margin-bottom:1rem; color:var(--light); text-shadow:0 0 15px var(--primary); }
        .store-title p { font-size:1.4rem; color:#b0ffff; max-width:800px; margin:0 auto; }
        
        .category-section { margin:5rem 0; }
        .category-title {
            font-size:2.8rem;
            color:var(--accent);
            text-align:center;
            margin-bottom:2.5rem;
            text-shadow:0 0 12px var(--primary);
            position:relative;
        }
        .category-title::after {
            content:'';
            position:absolute;
            bottom:-10px; left:50%; transform:translateX(-50%);
            width:140px; height:4px;
            background:linear-gradient(to right, transparent, var(--primary), transparent);
        }
        
        .products-grid {
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));
            gap:2rem;
        }
        
        .product-card {
            background:var(--card-bg);
            border-radius:16px;
            overflow:hidden;
            border:2px solid transparent;
            transition:all 0.4s ease;
            box-shadow:0 10px 25px rgba(0,0,0,0.5);
        }
        .product-card:hover {
            transform:translateY(-12px);
            border-color:var(--primary);
            box-shadow:0 20px 40px rgba(0,212,255,0.25);
        }
        
        .product-image { height:240px; background:#000; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .product-image img { width:90%; height:90%; object-fit:contain; transition:transform 0.5s ease; }
        .product-card:hover .product-image img { transform:scale(1.1); }
        
        .product-info { padding:1.8rem; text-align:center; }
        .product-info h3 { font-size:1.8rem; margin-bottom:0.8rem; color:var(--light); }
        .product-price { font-size:2.2rem; font-weight:bold; color:#00ffea; margin:1rem 0; text-shadow:0 0 8px #00ffea; }
        .product-description { color:#b0ffff; margin-bottom:1.2rem; font-size:1.05rem; }
        
        .btn-buy {
            background:linear-gradient(135deg, var(--primary), var(--secondary));
            color:#000;
            padding:1rem 2.2rem;
            border-radius:50px;
            font-weight:bold;
            font-size:1.2rem;
            cursor:pointer;
            border:none;
            transition:all 0.4s;
            box-shadow:0 5px 15px rgba(0,212,255,0.4);
        }
        .btn-buy:hover { transform:translateY(-4px); box-shadow:0 12px 30px rgba(0,212,255,0.6); }
        
        .coming-soon { text-align:center; color:#88ffff; font-size:1.5rem; margin:6rem 0; font-style:italic; }
        
        footer { background:#00141f; padding:4rem 0; text-align:center; border-top:1px solid var(--primary); color:#88ffff; }
        
        /* Modals */
        .modal {
            display:none;
            position:fixed;
            inset:0;
            background:rgba(0,31,46,0.92);
            z-index:2000;
            align-items:center;
            justify-content:center;
        }
        .modal-content {
            background:var(--card-bg);
            padding:2.5rem 2rem;
            border-radius:16px;
            border:2px solid var(--primary);
            box-shadow:0 0 40px rgba(0,212,255,0.4);
            max-width:420px;
            width:90%;
            text-align:center;
        }
        .modal h2 { color:var(--accent); font-size:2.2rem; margin-bottom:1.2rem; text-shadow:0 0 10px var(--primary); }
        .modal p { font-size:1.2rem; color:#b0ffff; margin-bottom:2rem; }
        .modal-btn {
            padding:1rem 2.5rem;
            border-radius:50px;
            font-size:1.2rem;
            font-weight:bold;
            cursor:pointer;
            border:none;
            transition:all 0.3s;
        }
        .modal-btn.primary {
            background:linear-gradient(135deg, var(--primary), var(--secondary));
            color:#000;
            box-shadow:0 5px 20px rgba(0,212,255,0.4);
        }
        .modal-btn.primary:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(0,212,255,0.6); }
        .modal-btn.secondary { background:#444; color:white; margin-left:1rem; }
        .modal-btn.secondary:hover { background:#666; }
        
        /* Modal login conta do jogo */
        #gameAccountModal .modal-content { max-width:450px; }
        .input-group { margin:1.5rem 0; text-align:left; }
        .input-group label { display:block; margin-bottom:0.5rem; color:#b0ffff; font-size:1.1rem; }
        .input-group input { width:100%; padding:1rem; border-radius:8px; border:1px solid var(--primary); background:#001f2e; color:var(--light); font-size:1.2rem; }
        .error-msg { color:#ff6b6b; font-size:1rem; margin-top:0.5rem; display:none; text-align:center; }
        
        @media (max-width:1024px) { .products-grid { grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); } }
        @media (max-width:768px) {
            .store-title h1 { font-size:3rem; }
            .category-title { font-size:2.4rem; }
            .header-content { justify-content:center; text-align:center; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">LOTUS <span>ROLEPLAY</span> - Loja VIP</div>
                <div class="user-info">
                    <?php
                    if (isset($_SESSION['discord_user'])) {
                        $user = $_SESSION['discord_user'];
                        $avatar_url = $user['avatar'] 
                            ? "https://cdn.discordapp.com/avatars/{$user['id']}/{$user['avatar']}.png?size=64" 
                            : "https://cdn.discordapp.com/embed/avatars/0.png";
                        
                        echo "<img src='$avatar_url' alt='Avatar' class='user-avatar'>";
                        echo "Bem-vindo, <strong>{$user['username']}</strong>";
                        
                        echo ' <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</a>';
                    } else {
                        $client_id = '1188569775438299277';
                        $redirect_uri = urlencode('http://localhost/loja/callback.php');
                        $scope = 'identify';
                        $auth_url = "https://discord.com/api/oauth2/authorize?client_id=$client_id&redirect_uri=$redirect_uri&response_type=code&scope=$scope";
                        echo "<a href='$auth_url' class='discord-btn'><i class='fab fa-discord'></i> Entrar com Discord</a>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Modal: Login Discord obrigatório -->
    <div class="modal" id="loginRequiredModal">
        <div class="modal-content">
            <h2>Oops!</h2>
            <p>Você precisa entrar com Discord para comprar!</p>
            <button class="modal-btn primary" onclick="window.location.href='<?php 
                $client_id = '1188569775438299277';
                $redirect_uri = urlencode('http://localhost/loja/callback.php');
                $scope = 'identify';
                echo "https://discord.com/api/oauth2/authorize?client_id=$client_id&redirect_uri=$redirect_uri&response_type=code&scope=$scope";
            ?>'">
                <i class="fab fa-discord"></i> Entrar agora
            </button>
            <button class="modal-btn secondary" onclick="document.getElementById('loginRequiredModal').style.display='none'">
                Fechar
            </button>
        </div>
    </div>

    <!-- Modal: Login da conta do jogo (obrigatório antes de confirmar compra) -->
    <div class="modal" id="gameAccountModal">
        <div class="modal-content">
            <h2>Login na Conta do Jogo</h2>
            <p>Para confirmar a compra e entregar o item na sua conta correta, faça login com seu nick e senha do servidor.</p>
            
            <div class="input-group">
                <label for="gameNick">Nick do jogo:</label>
                <input type="text" id="gameNick" placeholder="Seu nick exato" maxlength="24">
            </div>
            
            <div class="input-group">
                <label for="gamePass">Senha:</label>
                <input type="password" id="gamePass" placeholder="Sua senha">
            </div>
            
            <p id="loginError" class="error-msg">Nick ou senha incorretos!</p>
            
            <button class="modal-btn primary" onclick="validarContaJogo()">
                <i class="fas fa-sign-in-alt"></i> Logar e Confirmar
            </button>
            <button class="modal-btn secondary" onclick="fecharModalJogo()">
                Cancelar
            </button>
        </div>
    </div>

    <section class="store-title">
        <div class="container">
            <h1>Loja VIP Lotus Roleplay</h1>
            <p>Adquira itens exclusivos e domine as ruas de Los Santos com estilo!</p>
        </div>
    </section>

    <!-- Categoria 1: Casas Mapeadas -->
    <section class="category-section">
        <div class="container">
            <h2 class="category-title">Casas Mapeadas</h2>
            <div class="products-grid">
                <?php
                $casas = [
                    [
                        'nome' => 'Casa Mapeada Azul',
                        'preco' => 50.00,
                        'imagem' => 'https://cdn.discordapp.com/attachments/1441829665504493721/1469535279965798523/casa-azul-por-tras-de-um-plano-arquitetonico_13339-210592.PNG?ex=698802e1&is=6986b161&hm=086e980a038282dcf245bf61c760bb1800e2f34fce00bfcfd95483b1bee3bfd2&',
                        'key' => 'casa_azul'
                    ],
                    ['nome' => 'Casa Luxo 2', 'preco' => 50.00, 'imagem' => 'https://cdn.discordapp.com/attachments/1441829665504493721/1469535279965798523/casa-azul-por-tras-de-um-plano-arquitetonico_13339-210592.PNG?ex=698802e1&is=6986b161&hm=086e980a038282dcf245bf61c760bb1800e2f34fce00bfcfd95483b1bee3bfd2&', 'key' => 'casa_2'],
                    ['nome' => 'Casa Luxo 3', 'preco' => 50.00, 'imagem' => 'https://cdn.discordapp.com/attachments/1441829665504493721/1469535279965798523/casa-azul-por-tras-de-um-plano-arquitetonico_13339-210592.PNG?ex=698802e1&is=6986b161&hm=086e980a038282dcf245bf61c760bb1800e2f34fce00bfcfd95483b1bee3bfd2&', 'key' => 'casa_3'],
                    ['nome' => 'Casa Luxo 4', 'preco' => 50.00, 'imagem' => 'https://cdn.discordapp.com/attachments/1441829665504493721/1469535279965798523/casa-azul-por-tras-de-um-plano-arquitetonico_13339-210592.PNG?ex=698802e1&is=6986b161&hm=086e980a038282dcf245bf61c760bb1800e2f34fce00bfcfd95483b1bee3bfd2&', 'key' => 'casa_4'],
                ];
                foreach ($casas as $item) {
                    echo '<div class="product-card">
                            <div class="product-image"><img src="' . $item['imagem'] . '" alt="' . $item['nome'] . '"></div>
                            <div class="product-info">
                                <h3>' . $item['nome'] . '</h3>
                                <div class="product-price">R$ ' . number_format($item['preco'], 2, ',', '.') . '</div>
                                <button class="btn-buy" onclick="iniciarCompra(\'' . $item['key'] . '\', ' . $item['preco'] . ', \'' . addslashes($item['nome']) . '\', \'' . $item['imagem'] . '\')">
                                    <i class="fas fa-shopping-cart"></i> COMPRAR
                                </button>
                            </div>
                          </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Categoria 2: Carros -->
    <section class="category-section">
        <div class="container">
            <h2 class="category-title">Carros</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285289961108537439/1359771441565929573/AczJgsKWYtQ.png?ex=69877f17&is=69862d97&hm=b51fc688ab6dcea08701402a7a50615eadd639d90848f3865515ebe2ae8c4241&=&format=webp&quality=lossless&width=864&height=486" alt="Sultan">
                    </div>
                    <div class="product-info">
                        <h3>Sultan Tunado</h3>
                        <div class="product-price">R$ 50,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('sultan', 50.00, 'Sultan Tunado', 'https://cdn.discordapp.com/attachments/1285289961108537439/1359771441565929573/AczJgsKWYtQ.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285289961108537439/1324444653944045639/unknown.png?ex=698784b4&is=69863334&hm=a8d401e35708abb4bcd6f718dce47d6dcf48ee5e135e359a6b039402c74890c0&" alt="Infernus">
                    </div>
                    <div class="product-info">
                        <h3>Infernus</h3>
                        <div class="product-price">R$ 100,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('infernus', 100.00, 'Infernus', 'https://cdn.discordapp.com/attachments/.../unknown.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285289961108537439/1324446797565005875/gta_sa_2019-08-23_23-38-35-598.png?ex=698786b3&is=69863533&hm=01751a9dc1477ee80a19676c8f8c7d4304c5698a66a56e9fe62d7dab882fc7af&" alt="Elegy">
                    </div>
                    <div class="product-info">
                        <h3>Elegy</h3>
                        <div class="product-price">R$ 30,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('elegy', 30.00, 'Elegy', 'https://cdn.discordapp.com/attachments/.../gta_sa_2019-08-23_23-38-35-598.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285289961108537439/1324446726555435142/gta_sa_2019-09-05_15-42-03-100.png?ex=698786a2&is=69863522&hm=5c87aa89e492d4e132e119eec3d4d20ddbe5d02fc6e13d70924d83b2ffdb5f50&" alt="Cheetah">
                    </div>
                    <div class="product-info">
                        <h3>Cheetah</h3>
                        <div class="product-price">R$ 40,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('cheetah', 40.00, 'Cheetah', 'https://cdn.discordapp.com/attachments/.../gta_sa_2019-09-05_15-42-03-100.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categoria 3: Motos -->
    <section class="category-section">
        <div class="container">
            <h2 class="category-title">Motos</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290118323638314/1324385099814535259/bmw.png?ex=69874d3d&is=6985fbbd&hm=88e075e32789c3b94600c1dedc6e84e7bf86bffe4c88a7b7976c4cac3d75e907&" alt="NRG-500">
                    </div>
                    <div class="product-info">
                        <h3>NRG-500</h3>
                        <div class="product-price">R$ 150,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('nrg500', 150.00, 'NRG-500', 'https://cdn.discordapp.com/attachments/.../bmw.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290118323638314/1324384477627289708/Bif4JS8FBaY.png?ex=69874ca9&is=6985fb29&hm=550b85c45222019da059bf2967fc7b6460003b377e5a561dffe48c274790c38f&" alt="Sanchez">
                    </div>
                    <div class="product-info">
                        <h3>Sanchez</h3>
                        <div class="product-price">R$ 30,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('sanchez', 30.00, 'Sanchez', 'https://cdn.discordapp.com/attachments/.../Bif4JS8FBaY.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290118323638314/1324384203651154001/gallery2746.jpg?ex=69874c68&is=6985fae8&hm=589dc6809156afd7607cf77179ded83f56b8665ef7688bf6b8d12e121a86f050&" alt="FCR-900">
                    </div>
                    <div class="product-info">
                        <h3>FCR-900</h3>
                        <div class="product-price">R$ 30,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('fcr900', 30.00, 'FCR-900', 'https://cdn.discordapp.com/attachments/.../gallery2746.jpg?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290118323638314/1324384348018835597/Hbu56VqolsM-1.jpg?ex=69874c8a&is=6985fb0a&hm=d5f65fee1ce614ddf1ca00cb8e1966cf8882457e24b658dd0becfd262384aa82&" alt="BF-400">
                    </div>
                    <div class="product-info">
                        <h3>BF-400</h3>
                        <div class="product-price">R$ 30,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('bf400', 30.00, 'BF-400', 'https://cdn.discordapp.com/attachments/.../Hbu56VqolsM-1.jpg?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categoria 4: Aviões / Helicópteros -->
    <section class="category-section">
        <div class="container">
            <h2 class="category-title">Aviões / Helicópteros</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290902696235109/1324443969899335771/maxresdefault.jpg?ex=69878411&is=69863291&hm=211069fc3fe91a186ff96a5478a7a8aaade740f14c42ac0d4b79d7062304fc3c&" alt="Hunter">
                    </div>
                    <div class="product-info">
                        <h3>Hunter</h3>
                        <div class="product-price">R$ 350,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('hunter', 350.00, 'Hunter', 'https://cdn.discordapp.com/attachments/.../maxresdefault.jpg?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290902696235109/1290621756217757738/20201102_203200.jpg?ex=6987bced&is=69866b6d&hm=47cdcf8177a6f58e21b805f91412e30988002ba0d018ae8162abb85ea7184db9&" alt="Leviathan">
                    </div>
                    <div class="product-info">
                        <h3>Leviathan</h3>
                        <div class="product-price">R$ 150,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('leviathan', 150.00, 'Leviathan', 'https://cdn.discordapp.com/attachments/.../20201102_203200.jpg?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290902696235109/1324439660344377355/Ultragaz-Mods1.png?ex=6987800d&is=69862e8d&hm=f0bb1b041fed3039af1344ffa7874b8e8850056cb298f32e9b019e5dc7a4a77d&" alt="Hydra">
                    </div>
                    <div class="product-info">
                        <h3>Hydra</h3>
                        <div class="product-price">R$ 550,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('hydra', 550.00, 'Hydra', 'https://cdn.discordapp.com/attachments/.../Ultragaz-Mods1.png?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://cdn.discordapp.com/attachments/1285290902696235109/1290621520820834375/1357425620_gta_sa2013-01-0519-16-22-39-1.jpg?ex=6987bcb5&is=69866b35&hm=e4f8de04973200587df3d5f85b69e9f0f9f0530fb5766341c208b17791233d6b&" alt="Shamal">
                    </div>
                    <div class="product-info">
                        <h3>Shamal</h3>
                        <div class="product-price">R$ 750,00</div>
                        <button class="btn-buy" onclick="iniciarCompra('shamal', 750.00, 'Shamal', 'https://cdn.discordapp.com/attachments/.../1357425620_gta_sa2013-01-0519-16-22-39-1.jpg?...')">
                            <i class="fas fa-shopping-cart"></i> COMPRAR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="coming-soon">
        Mais categorias e itens em breve! Fique ligado no Discord para novidades.
    </div>

    <footer>
        <div class="container">
            <p>© 2025 Lotus Roleplay - Loja Oficial. Todos os direitos reservados.</p>
            <p>IP do servidor: 190.102.42.40:7793</p>
        </div>
    </footer>

    <script>
        let compraPendente = null;

        function iniciarCompra(item, preco, nomeItem, imagemUrl) {
            <?php if (!isset($_SESSION['discord_user'])) { ?>
                document.getElementById('loginRequiredModal').style.display = 'flex';
                return;
            <?php } ?>

            compraPendente = { item, preco, nomeItem, imagemUrl };

            document.getElementById('gameAccountModal').style.display = 'flex';
            document.getElementById('loginError').style.display = 'none';
            document.getElementById('gameNick').value = '';
            document.getElementById('gamePass').value = '';
        }

        function fecharModalJogo() {
            document.getElementById('gameAccountModal').style.display = 'none';
            compraPendente = null;
        }

        function validarContaJogo() {
            const nick = document.getElementById('gameNick').value.trim();
            const senha = document.getElementById('gamePass').value;

            if (!nick || !senha) {
                document.getElementById('loginError').textContent = "Preencha nick e senha!";
                document.getElementById('loginError').style.display = 'block';
                return;
            }

            fetch('validar_login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nick=${encodeURIComponent(nick)}&senha=${encodeURIComponent(senha)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('gameAccountModal').style.display = 'none';
                    
                    const url = `confirmar-compra.php?item=${encodeURIComponent(compraPendente.item)}&preco=${compraPendente.preco}&nome=${encodeURIComponent(compraPendente.nomeItem)}&imagem=${encodeURIComponent(compraPendente.imagemUrl)}`;
                    window.location.href = url;
                } else {
                    document.getElementById('loginError').textContent = data.message || "Nick ou senha incorretos!";
                    document.getElementById('loginError').style.display = 'block';
                }
            })
            .catch(() => {
                document.getElementById('loginError').textContent = "Erro ao conectar. Tente novamente.";
                document.getElementById('loginError').style.display = 'block';
            });
        }
    </script>

</body>
</html>