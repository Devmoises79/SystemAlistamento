<?php
/*
========================================================
 Intenção do Projeto
--------------------------------------------------------
 Este programa simula um sistema simples (que usa como exemplo o 
 alistamento).

 Ele calcula a idade do usuário com base no ano atual e
 no ano de nascimento, e exibe mensagens diferentes de
 acordo com a idade:
   - Menor de idade
   - Exatamente 18 anos (recém maior de idade)
   - Maior de 18 anos
========================================================
*/


// Definindo o nome do usuário
$nome = "Maria";

// Definindo a idade pelo ano de nascimento do usuário
$anoAtual = 2025;
$dataNascimento = 2000;

// Calculando a idade com base no ano atual menos o ano de nascimento
$idade = $anoAtual - $dataNascimento;

// Exibindo mensagem de boas-vindas
echo "==== Bem-vindo ao sistema ====\n";
echo "\n";
echo "================================ \n";
echo "Bem vindo $nome! \n";

// Estrutura condicional para verificar a idade do usuário
if ($idade == 18) {
    // Caso a idade seja exatamente 18 anos
    print("$nome é maior de idade! O exército te espera");
} elseif ($idade > 18) {
    // Caso a idade seja maior que 18 anos
    print("$nome, você tem mais de 18 anos! Sua idade é $idade anos. Caso não tenha se apresentado, se direcione ao quartel mais próximo do seu endereço. ");
} else {
    // Caso a idade seja menor que 18 anos
    print("$nome, você é menor de idade.");
}
?>
