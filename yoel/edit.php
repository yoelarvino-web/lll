<?php
include 'koneksi.php';
$id = $_GET['id'];

// Validasi query SELECT
$query = mysqli_query($conn, "SELECT * FROM alumni WHERE Id_Alumni=$id");
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Edit Data Alumni</h2>
    <form method="POST">
        <input type="text" name="Nama_Lengkap" placeholder="Nama Lengkap" value="<?= $data['Nama_Lengkap'] ?>" required>
        <input type="number" name="Tahun_Lulus" placeholder="Tahun Lulus" value="<?= $data['Tahun_Lulus'] ?>" required>
        <input type="text" name="Jurusan" placeholder="Jurusan" value="<?= $data['Jurusan'] ?>" required>
        <input type="text" name="Pekerjaan_Saat_Ini" placeholder="Pekerjaan Saat Ini" value="<?= $data['Pekerjaan_Saat_Ini'] ?>" required>
        <input type="text" name="Nomor_Telepon" placeholder="Nomor Telepon" value="<?= $data['Nomor_Telepon'] ?>" required>
        <input type="text" name="Email" placeholder="Email" value="<?= $data['Email'] ?>" required>
        <textarea name="Alamat" placeholder="Alamat" required><?= $data['Alamat'] ?></textarea>
        <button type="submit" name="update">Simpan</button>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $sql = "UPDATE alumni SET
            Nama_Lengkap='$_POST[Nama_Lengkap]',
            Tahun_Lulus='$_POST[Tahun_Lulus]',
            Jurusan='$_POST[Jurusan]',
            Pekerjaan_Saat_Ini='$_POST[Pekerjaan_Saat_Ini]',
            Nomor_Telepon='$_POST[Nomor_Telepon]',
            Email='$_POST[Email]',
            Alamat='$_POST[Alamat]'
            WHERE Id_Alumni=$id";

        if (mysqli_query($conn, $sql)) {
            echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
        } else {
            echo "<p>Gagal update: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>

</html>