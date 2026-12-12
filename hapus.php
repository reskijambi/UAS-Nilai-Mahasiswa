
<?php
session_start();

// Memeriksa apakah ID tersedia
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Memeriksa apakah data mahasiswa tersedia
    if (isset($_SESSION['mahasiswa'][$id])) {

        unset($_SESSION['mahasiswa'][$id]);

        // Mengatur ulang nomor index
        $_SESSION['mahasiswa'] = array_values($_SESSION['mahasiswa']);

        $_SESSION['pesan'] = "Data mahasiswa berhasil dihapus!";

    } else {
        $_SESSION['pesan'] = "Data mahasiswa tidak ditemukan!";
    }
}

// Kembali ke halaman utama
header("Location: index.php");
exit;
?>
