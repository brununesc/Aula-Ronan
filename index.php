<?php
//aqui vai código php
$nome = "Bruna";
echo "<h1 style='color:red;'>Olá, mundo</h1>";
echo "Nome: " . $nome; //o PONTO faz a concatenação (junção) de textos e variáveis 

$anoNascimento = 2004;

$idade = 2025 - $anoNascimento;
echo "<br>Idade: " . $idade;

echo "<p>Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";

echo gettype($idade);
echo "<br>";

var_dump($idade);
echo "<br>";
var_dump(is_float($idade));
echo "<br>";
var_dump(is_int($idade));
echo "<br>";
var_dump(is_string($idade));

$numeroComoTexto = "1234";
$numeroConvertido = (float)$numeroComoTexto;

echo $numeroConvertido


?>



<!--aqui vai código html