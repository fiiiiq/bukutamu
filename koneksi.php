<?php
$host = "localhost";
$user = "root";
$pasword = "";
$db = "db_bukutamu";

$koneksi = new Mysqli($host, $user, $pasword, $db);

if ($koneksi->connect_errno) {
    echo "koneksi gaga!";
}
