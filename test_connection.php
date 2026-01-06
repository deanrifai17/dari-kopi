<?php
require_once 'config/database.php';

if ($conn) {
    echo "✅ Koneksi database berhasil!<br>";
    echo "Database: " . $db . "<br>";
    echo "Host: " . $host;
} else {
    echo "❌ Koneksi gagal: " . mysqli_connect_error();
}

mysqli_close($conn);
?>