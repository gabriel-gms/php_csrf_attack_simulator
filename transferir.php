<?php
session_start();
if(empty($_SESSION['user'])){
    die('Usuário não autenticado');
}

$conta_destino = $_GET['conta_destino'];
$valor = $_GET['valor'];
$_SESSION['saldo'] -= $valor;

echo "Olá ".$_SESSION['user'].". Transferência de R$ $valor para a conta $conta_destino";
echo "<br> Seu novo saldo é: ".$_SESSION['saldo'];