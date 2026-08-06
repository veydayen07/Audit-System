<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil nama file script yang sedang diakses saat ini
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME']));

// Halaman yang boleh diakses oleh pengguna yang BELUM login
$guestPages = ['login.php', 'register.php'];

$isLoggedIn = isset($_SESSION['user_id']);

if ($isLoggedIn) {
    // Jika pengguna sudah login, mereka tidak boleh mengakses halaman login dan register
    if (in_array($currentPage, $guestPages)) {
        header('Location: index.php');
        exit();
    }
} else {
    // Jika pengguna belum login, mereka hanya boleh mengakses halaman di $guestPages
    if (!in_array($currentPage, $guestPages)) {
        header('Location: login.php');
        exit();
    }
}
