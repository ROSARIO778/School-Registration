<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "pendaftaran";

$koneksi = mysqli_connect($server, $user, $password, $database) or die (mysqli_error($koneksi));