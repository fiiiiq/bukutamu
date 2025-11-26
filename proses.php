<?php
require 'koneksi.php';

// CREATE
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "INSERT INTO tamu(nama, email, komentar)
            VALUES ('$nama','$email','$komentar')";
    $query = $koneksi->query($sql);

    if ($query) {
        echo "Berhasil menyimpan data<br>";
        echo "<a href='index.php?p=bukutamu'>Tampilkan list tamu</a>";
    } else {
        echo "Gagal menyimpan data";
    }
}

// DELETE
if (isset($_GET['aksi']) && $_GET['aksi'] == 'delete') {
    $id = $_GET['id'];
    $query = $koneksi->query("DELETE FROM tamu WHERE id='$id'");

    if ($query) {
        echo "Berhasil menghapus data<br>";
        echo "<a href='index.php?p=bukutamu'>Tampilkan list tamu</a>";
    } else {
        echo "Gagal menghapus data";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "UPDATE tamu SET 
                nama='$nama',
                email='$email',
                komentar='$komentar'
            WHERE id='$id'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php?p=bukutamu");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
