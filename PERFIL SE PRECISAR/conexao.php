<?php
$host = "Localhost";
$port = 3306;
$socket ="";
$user = "root";
$password = "";
$dbname = "TCC"; // Nome do banco de dados

// Estabeleça a conexão com o banco de dados
$con = new mysqli($host, $user, $password, $dbname, $port, $socket);

// Verifique se ocorreu algum erro na conexão
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}