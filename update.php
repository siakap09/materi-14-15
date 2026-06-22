<?php
    include 'koneksi.php';

    $id     = $_POST['id'];
    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $alamat = $_POST['alamat'];

    $stmt = $pdo->prepare("UPDATE mahasiswa SET nama = :nama, nim = :nim, alamat = :alamat WHERE id = :id");
    $stmt->execute([':nama' => $nama, ':nim' => $nim, ':alamat' => $alamat, ':id' => $id]);

    header("location: index.php");
    exit();
?>
