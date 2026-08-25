<?php
$host="127.0.0.1";
$port=3306;
$socket="";
$user="root";
$password="";
$dbname="TCC";

$conn = new mysqli($host, $user, $password, $dbname, $port, $socket)
	or die ('Não foi possível conexão com o Banco de Dados' . mysqli_connect_error());

//$con->close();

?>