<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP Supabase</title>
</head>
<body>
    <h2>CRUD DATA MAHASISWA</h2><br/>
    <a href="tambah.php"> + TAMBAH MAHASISWA </a> <br/>

<table border="1">
<tr>
    <th>No.</th>
    <th>Nama</th>
    <th>NIM</th>
    <th>Alamat</th>
    <th>Opsi</th>
</tr>
<?php
    include 'koneksi.php';
    $no = 1;
    $stmt = $pdo->query("SELECT * FROM mahasiswa");
    while ($d = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>
    <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo htmlspecialchars($d['nama']) ?></td>
        <td><?php echo htmlspecialchars($d['nim']) ?></td>
        <td><?php echo htmlspecialchars($d['alamat']) ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id'] ?>">EDIT</a>
            <a href="hapus.php?id=<?php echo $d['id'] ?>">HAPUS</a>
        </td>
    </tr>
<?php } ?>
</table>
</body>
</html>
