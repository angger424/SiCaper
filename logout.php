<?php
session_start(); // Memulai sesi

// Hentikan semua variabel sesi
session_unset();

// Hancurkan sesi
session_destroy();

// Arahkan pengguna kembali ke halaman login
header("Location: login.php"); // Ganti 'login.php' dengan nama file halaman login-mu jika berbeda
exit(); // Hentikan eksekusi skrip lebih lanjut setelah redirect
?>
