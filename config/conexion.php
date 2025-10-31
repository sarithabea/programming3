<?php

$server = "sql100.infinityfree.com";
$username = "if0_40268771";
$password = "RRxDyQMHaGv5NXd";
$database = "if0_40268771_contactos";

$conn = mysqli_connect($server, $username, $password, $database);

if(!$conn){
    die("❌ Conexión fallida: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>