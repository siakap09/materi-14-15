<?php
    include 'koneksi.php';

    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header("location: index.php");
    exit();
?>
