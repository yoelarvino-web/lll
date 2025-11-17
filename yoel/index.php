<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Data Alumni Sekolah</h2>
    <a href="tambah.php">+ Tambah Data</a>
    <table>
        <tr>
            <th>Nama_Lengkap</th>
            <th>Id_Alumni</th>
            <th>Tahun_Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan_Saat_Ini</th>
            <th>Nomor_Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>ubah</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
        <td>{$row['Nama_Lengkap']}</td>
        <td>{$row['Id_Alumni']}</td>
        <td>{$row['Tahun_Lulus']}</td>
        <td>{$row['Jurusan']}</td>
        <td>{$row['Pekerjaan_Saat_Ini']}</td>
        <td>{$row['Nomor_Telepon']}</td>
        <td>{$row['Alamat']}</td>
       
        <td>
          <a href='edit.php?id={$row['Id_Alumni']}'>Edit</a> |
          <a href='hapus.php?id={$row['Id_Alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
        </td>
      </tr>";
        }
        ?>
    </table>
</body>

</html>