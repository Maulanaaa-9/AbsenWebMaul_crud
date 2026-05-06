<?php 
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nama) VALUES ('$nama')");
    header("Location: index.php"); // Refresh halaman
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
}

$isEdit = false;
$editNama = "";
$editId = "";
if (isset($_GET['edit'])) {
    $isEdit = true;
    $editId = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$editId");
    $dataEdit = mysqli_fetch_assoc($result);
    $editNama = $dataEdit['nama'];
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Sederhana Mahasiswa</title>
</head>
<body>

    <h2>CRUD Sederhana</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $editId; ?>">
        <input type="text" name="nama" placeholder="Masukkan nama" value="<?= $editNama; ?>" required>
        
        <?php if ($isEdit): ?>
            <button type="submit" name="update">Update</button>
            <a href="index.php">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>

    <br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM mahasiswa"); // [cite: 6]
        while ($row = mysqli_fetch_assoc($data)) : 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td>
                <a href="index.php?edit=<?= $row['id']; ?>">Edit</a> | 
                <a href="index.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>