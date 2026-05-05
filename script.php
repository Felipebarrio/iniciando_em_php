<?php 

print_r($_POST);
$email = $_POST{'email'};
$dt_nascimento = $_POST{'dt_nascimento'};
$genero = $_POST{'genero'};
$estado = $_POST{'estado'};
$senha = $_POST{'senha'};

echo "Seu email é ".$email;
echo "Sua data de nascimento é ".$dt_nascimento;

?>