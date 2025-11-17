<?php
include 'koneksi.php';

// Ambil ID dari parameter URL
$id = $_GET['id'];

// Query hapus data berdasarkan Id_Alumni
$sql = "DELETE FROM alumni WHERE Id_Alumni=$id";

// Eksekusi query dan cek hasilnya
if (mysqli_query($conn, $sql)) {
    // Jika berhasil, kembali ke halaman utama
    header("Location: index.php");
    exit;
} else {
    // Jika gagal, tampilkan pesan error
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>