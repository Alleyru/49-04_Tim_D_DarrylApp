<?php
require 'connect.php';

if (isset($_POST['create'])) {
    $nama   = trim($_POST['nama_kendaraan'] ?? '');
    $jenis  = $_POST['jenis_kendaraan'] ?? '';
    $seri   = strtoupper(trim($_POST['nomor_seri'] ?? ''));
    $status = $_POST['status'] ?? '';

 $query = "INSERT INTO kendaraan (nama_kendaraan, jenis, nomor_seri, status)
    VALUES ('$nama', '$jenis', '$seri', '$status')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "
        <script>
        alert('Kendaraan berhasil ditambahkan');
        window.location='proyekpaw.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Kendaraan gagal ditambahkan');
        window.location='proyekpaw.php';
        </script>
        ";
        exit;
    }
}



