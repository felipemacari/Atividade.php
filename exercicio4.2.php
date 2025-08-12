<?php
session_start();//começa a seção

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //passa para as variáveis do PHP o que foi dito no form
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;

    //confere se ja existe uma seção
    if (!isset($_SESSION['produtos'])) {
        $_SESSION['produtos'] = [];
    }
    //vai coloca nome, preço e qtd, na seção
    $_SESSION['produtos'][] = [
        'nome' => $nome,
        'preco' => $preco,
        'quantidade' => $quantidade
    ];
    //evita o reenvio de dados caso F5 na página
    header("Location: exercicio4.2.php");
    exit;
}
//vê se tem produto cadastrado, se tiver ele exibe, senão ele diz nenhum produto cadastrado
if (isset($_SESSION['produtos']) && count($_SESSION['produtos']) > 0) {
    echo "<h2>Produtos cadastrados:</h2><ul>";
    foreach ($_SESSION['produtos'] as $produto) {
        echo "<li>Nome: {$produto['nome']} | Preço: R$ {$produto['preco']} | Quantidade: {$produto['quantidade']}</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Nenhum produto cadastrado.</p>";
}
?>