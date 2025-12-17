<?php
$db_serveur = "localhost";
$db_user = "root";
$db_pass = "amine@2002@N";
$db_name = "bankly_v2";
$connect = "";

$connect = mysqli_connect(
    $db_serveur,
    $db_user,
    $db_pass,
    $db_name
);

if (!$connect) {
    die("la connection avec database ne fait pas ." . mysqli_connect_error());
}
?>