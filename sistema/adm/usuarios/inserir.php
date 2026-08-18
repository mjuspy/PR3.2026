<?php
require_once("../../conexao.php");
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$nivel = $_POST["nivel"];

$id = $_POST["id"];
 
if($nome == ""){
    echo "O Nome é de preenchimento obrigatório";
    exit();
}

if($email == ""){
    echo "O Email é de preenchimento obrigatório";
    exit();
}

if($senha == ""){
    echo "O A Senha é de preenchimento obrigatório";
    exit();
}
?>