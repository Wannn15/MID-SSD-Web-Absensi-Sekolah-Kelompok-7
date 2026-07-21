<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

require "../../config/config.php";
require "../../config/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location:index.php");
    exit;
}

// Cek apakah kelas ada
$cek = mysqli_prepare($conn, "SELECT id FROM classes WHERE id=?");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) == 0) {

    echo "<script>
        alert('Data kelas tidak ditemukan.');
        window.location='index.php';
    </script>";
    exit;
}

/*
Jika nanti tabel students sudah dibuat,
tambahkan pengecekan agar kelas yang masih memiliki siswa
tidak bisa dihapus.

Contoh:

SELECT COUNT(*) FROM students WHERE class_id=?
*/

$hapus = mysqli_prepare($conn, "DELETE FROM classes WHERE id=?");
mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {

    header("Location:index.php?success=hapus");
    exit;

} else {

    echo "<script>
        alert('Gagal menghapus kelas.');
        window.location='index.php';
    </script>";

}