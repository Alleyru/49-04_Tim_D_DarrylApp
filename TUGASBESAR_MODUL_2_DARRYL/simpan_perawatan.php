<?php
require 'connect.php';

if (isset($_POST['create'])) {
    $seri    = trim($_POST['nomor_seri'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $jenis   = trim($_POST['jenis_perawatan'] ?? '');
    $ket     = trim($_POST['keterangan'] ?? '');

    $tgl_obj   = DateTime::createFromFormat('Y-m-d', $tanggal);
    $tgl_valid = $tgl_obj && $tgl_obj->format('Y-m-d') === $tanggal;

    if ($seri === '' || !$tgl_valid || $jenis === '' || $ket === '') {
        echo "
        <script>
        alert('Data tidak valid');
        window.location='proyekpaw.php';
        </script>
        ";
    }

        $query = "INSERT INTO perawatan (nomor_seri, tanggal, jenis_perawatan, keterangan) 
        VALUES ('$seri', '$tanggal', '$jenis', '$ket')";
        mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            echo "
            <script>
            alert('Data berhasil ditambahkan');
            window.location='proyekpaw.php';
            </script>
            ";
        } 
        else {
            echo "
            <script>
            alert('Data gagal ditambahkan');
            window.location='proyekpaw.php';
            </script>
            ";
        }

    }
    exit;

header('Location: proyekpaw.php');
exit;