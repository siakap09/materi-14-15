<?php
    include 'koneksi.php';

    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $alamat = $_POST['alamat'];

    $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama, nim, alamat) VALUES (:nama, :nim, :alamat)");
    $stmt->execute([':nama' => $nama, ':nim' => $nim, ':alamat' => $alamat]);

    header("location: index.php");
    exit();
?>
