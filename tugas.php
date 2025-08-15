<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $prioritas = $_POST['prioritas'];
    $deadline = $_POST['deadline'];
    $today = date('Y-m-d');

    if ($deadline <= $today) {
        echo "<script>alert('Deadline harus setelah hari ini!'); window.location='tugas.php';</script>";
        exit;
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $conn->query("UPDATE tugas SET nama_tugas='$nama', deskripsi='$deskripsi', prioritas='$prioritas', tanggal_deadline='$deadline' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO tugas (nama_tugas, deskripsi, prioritas, tanggal_deadline, status) VALUES ('$nama', '$deskripsi', '$prioritas', '$deadline', 0)");
    }

    header("Location: tugas.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM tugas WHERE id = $id");
    header("Location: tugas.php");
    exit;
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $dataEdit = $conn->query("SELECT * FROM tugas WHERE id = $id")->fetch_assoc();
}

if (isset($_GET['status'])) {
    $id = $_GET['status'];
    $cek = $conn->query("SELECT status FROM tugas WHERE id=$id")->fetch_assoc();
    $newStatus = $cek['status'] == 0 ? 1 : 0;
    $conn->query("UPDATE tugas SET status=$newStatus WHERE id=$id");
    header("Location: tugas.php");
    exit;
}

$tugas = $conn->query("SELECT * FROM tugas ORDER BY tanggal_deadline ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <body>
    <div class="top-bar">
        <a href="index.php" class="logout-btn">Back</a>
    </div>

    <h2>To Do List</h2>

    <table>
        <!-- tabel -->
    </table>
</body>

    <form method="post" class="form-tugas">
        <input type="hidden" name="id" value="<?= isset($dataEdit) ? $dataEdit['id'] : '' ?>">
        
        <label>Nama Tugas</label>
        <input type="text" name="nama" required value="<?= isset($dataEdit) ? $dataEdit['nama_tugas'] : '' ?>">

        <label>Deskripsi</label>
        <input type="text" name="deskripsi" required value="<?= isset($dataEdit) ? $dataEdit['deskripsi'] : '' ?>">

        <label>Pilih Prioritas</label>
        <select name="prioritas" required>
            <option value="">-- Pilih --</option>
            <option value="Penting Mendesak" <?= isset($dataEdit) && $dataEdit['prioritas'] == "Penting Mendesak" ? 'selected' : '' ?>>Penting Mendesak</option>
            <option value="Penting Tidak Mendesak" <?= isset($dataEdit) && $dataEdit['prioritas'] == "Penting Tidak Mendesak" ? 'selected' : '' ?>>Penting Tidak Mendesak</option>
            <option value="Tidak Penting Mendesak" <?= isset($dataEdit) && $dataEdit['prioritas'] == "Tidak Penting Mendesak" ? 'selected' : '' ?>>Tidak Penting Mendesak</option>
            <option value="Tidak Penting Tidak Mendesak" <?= isset($dataEdit) && $dataEdit['prioritas'] == "Tidak Penting Tidak Mendesak" ? 'selected' : '' ?>>Tidak Penting Tidak Mendesak</option>
        </select>

        <label>Deadline Tugas</label>
        <input type="date" name="deadline" required value="<?= isset($dataEdit) ? $dataEdit['tanggal_deadline'] : '' ?>">

        <button type="submit" name="<?= isset($dataEdit) ? 'update' : 'tambah' ?>">
            <?= isset($dataEdit) ? 'Update Tugas' : 'Tambah Tugas' ?>
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Deskripsi</th>
                <th>Prioritas</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = $tugas->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_tugas'] ?></td>
                <td><?= $row['deskripsi'] ?></td>
                <td><?= $row['prioritas'] ?></td>
                <td><?= $row['tanggal_deadline'] ?></td>
                <td>
                    <a href="?status=<?= $row['id'] ?>" 
                       class="status <?= $row['status'] == 0 ? 'belum' : 'selesai' ?>" 
                       onclick="return confirm('Ubah status tugas ini?')">
                        <?= $row['status'] == 0 ? 'Belum' : 'Selesai' ?>
                    </a>
                </td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>" class="btn edit">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" class="btn hapus" onclick="return confirm('Yakin ingin menghapus tugas ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>