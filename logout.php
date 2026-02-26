<?php
session_start();

// Destroi toda a sessão
session_unset();
session_destroy();

// Redireciona para a loja
header('Location: loja.php');
exit;
?>