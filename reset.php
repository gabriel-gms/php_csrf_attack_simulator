<?php
session_start();
$_SESSION['user'] = "Gabriel";
$_SESSION['saldo'] = 51000;
echo "Saldo resetado!";