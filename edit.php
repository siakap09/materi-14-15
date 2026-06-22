<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD DATA MAHASISWA</title>
</head>
<body>
    <h2> CRUD DATA MAHASIWA - EDIT DATA MAHASISWA</h2>
    <a href="index.php">KEMBALI</a><br/>
    <h3>EDIT DATA MAHASISWA</h3>
    <?php
        include 'koneksi.php';
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = :id");
        $stmt->execute([':id' => $id]);
        while ($d = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>

    <form method="post" action="update.php">
    <table>
        <tr>
            <td>Nama</td>
            <td>
                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                <input type="text" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>">
            </td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>
                <input type="number" name="nim" value="<?php echo htmlspecialchars($d['nim']); ?>">
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>
                <input type="text" name="alamat" value="<?php echo htmlspecialchars($d['alamat']); ?>">
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" value="SIMPAN">
            </td>
        </tr>
    </table>
    </form>
    <?php } ?>
</body>
</html>
