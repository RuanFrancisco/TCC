<?php

$host="127.0.0.1";
$user="root";
$password="";
$dbname="TCC";

$con = new mysqli($host, $user, $password, $dbname)
	or die ('Não foi possível fazer conexão com o banco' . mysqli_connect_error());

//$con->close();

?>