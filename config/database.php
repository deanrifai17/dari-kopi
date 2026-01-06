<?php
$host = "localhost";
// $user = "oxsociety_admin";
// $pass = "a)BM~oo!2aAx0M(3";
$user = "root";
$pass = "";
$db   = "coffe_shop_oxsociety";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
