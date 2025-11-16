<?php




$username = "root";
$password = "";

$db = new PDO("mysql:host=127.0.0.11;dbname=bilal;", $username, $password);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);






?>