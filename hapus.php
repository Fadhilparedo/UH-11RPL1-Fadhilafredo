<?php
include "koneksi.php";

$id = $_GET['id'];

$cek = mysqli_query($koneksi, "SELECT foto_dosen FROM tbl_narnaanda WHERE id='$id'");
$data = mysqli_fetch_array($cek);

if ($data) {
    if ($data['foto_dosen'] != "" && file_exists("uploads/" . $data['foto_dosen'])) {
        unlink("uploads/" . $data['foto_dosen']);
    }

    mysqli_query($koneksi, "DELETE FROM tbl_narnaanda WHERE id='$id'");
}

header("location:index.php");
