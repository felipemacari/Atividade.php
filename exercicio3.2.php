<?php
if (isset($_GET['numero'])) {
$numero = $_GET['numero']; // Pega o número digitado e guarda na variável $numero
echo "<h2>Tabuada do $numero</h2>"; // Mostra o título do número escolhido

for ($i = 1; $i <= 10; $i++) { // Faz um loop de 1 a 10
$resultado = $numero * $i; // Multiplica o número por 10
echo "$numero x $i = $resultado<br>"; // Mostra o resultado da conta na tela
}
} // Fecha o if (caso o número tenha sido enviado)

?>