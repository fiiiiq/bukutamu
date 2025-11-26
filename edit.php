<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = $_GET['id'];
$sql = "SELECT * FROM tamu WHERE id='$id'";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan!");
}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h2>Edit Data Tamu</h2>
        <form action="proses.php" method="POST">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Komentar</label>
                <textarea name="komentar" class="form-control" required><?= $data['komentar'] ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</body>

</html>