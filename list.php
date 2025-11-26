        <br>
        <h1>List Data Buku Tamu</h1>
        <br>
        <table class="table table-striped-columns">
            <thead>
                <tr style='text-align: center;'>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Hari Tanggal ( Data Dibuat )</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("koneksi.php");
                $sql = "SELECT * FROM tamu";
                $tampil = mysqli_query($koneksi, $sql);
                $no = 1;
                $data = $tampil->fetch_all(MYSQLI_ASSOC);
                foreach ($data as $row) {
                    $time = ($row["date_create"]);
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row["nama"]; ?></td>
                        <td><?php echo date('l, d-m-Y H:i:s', strtotime($time)); ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td><?php echo $row["komentar"]; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">edit</a>
                            <a onclick="return confirm ('apakah anda yakin?')" href="proses.php?id=<?= $row['id'] ?>&aksi=hapus" class="btn btn-danger">hapus</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        <a href=" create.php" class="btn btn-success">Input Data Tamu</a>