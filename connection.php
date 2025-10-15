<?php

$db_server = "localhost";
$db_admin = "root";
$db_pass = "";
$db_name = "adiyamankitapmarketi";
$db_tablo = "users";
$db_products = "products";
$db_talepler = "talepler";
$db_duyurular = "duyurular";


$connect = mysqli_connect($db_server, $db_admin, $db_pass);

@mysqli_select_db($connect, $db_name);


?>