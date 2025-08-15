<?php
include 'koneksi.php';

if (!isset($_GET['id'])) { header("Location: tugas.php"); exit; }
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM daftar_tugas WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $prioritas = $_POST['prioritas'];
    $deadline = $_POST['deadline'];

    $stmt = $koneksi->prepare("UPDATE daftar_tugas SET nama_tugas=?, deskripsi=?, prioritas=?, deadline=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama, $deskripsi, $prioritas, $deadline, $id);
    $stmt->execute();
    header("Location: tugas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tosca-bg">

<div class="top-bar">
    <a href="tugas.php" class="logout-btn">Kembali</a>
</div>

<h2>Edit Tugas</h2>

<form method="POST">
    <input type="text" name="nama" value="<?= $data['nama_tugas'] ?>" required>
    <input type="text" name="deskripsi" value="<?= $data['deskripsi'] ?>" required>
    <select name="prioritas" required>
        <option <?= $data['prioritas']=='Penting Mendesak'?'selected':'' ?>>Penting Mendesak</option>
        <option <?= $data['prioritas']=='Penting Tidak Mendesak'?'selected':'' ?>>Penting Tidak Mendesak</option>
        <option <?= $data['prioritas']=='Tidak Penting Mendesak'?'selected':'' ?>>Tidak Penting Mendesak</option>
        <option <?= $data['prioritas']=='Tidak Penting Tidak Mendesak'?'selected':'' ?>>Tidak Penting Tidak Mendesak</option>
    </select>
    <input type="date" name="deadline" value="<?= $data['deadline'] ?>" required>
    <button type="submit">Update</button>
</form>

</body>
</html>