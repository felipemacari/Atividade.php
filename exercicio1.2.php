<?php

$usuario_correto = "admin";
$senha_correta = "123456";

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

if ($usuario == $usuario_correto && $senha == $senha_correta) {
	echo "Bem-Vindo!!!";
} else {
	echo "Senha ou usuário incorretos!";
}
?>
