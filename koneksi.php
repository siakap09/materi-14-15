<?php
$host     = 'db.YOUR_PROJECT_REF.supabase.co';
$dbname   = 'postgres';
$user     = 'postgres';
$password = 'YOUR_DB_PASSWORD';
$port     = '5432';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
