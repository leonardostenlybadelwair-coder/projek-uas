<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "my_music";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {

    die("" . mysqli_connect_error());
}else

?>