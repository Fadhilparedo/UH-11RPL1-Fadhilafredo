<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $foto);
    mysqli_query(
        $koneksi,
        "INSERT INTO tbl_narnaanda
        (nidn, nama_dosen, tgl_mulai_tugas, jenjang_pendidikan, bidang_keilmuan, foto_dosen)
        VALUES
        ('$_POST[nidn]', '$_POST[nama_dosen]', '$_POST[tgl_mulai_tugas]', '$_POST[jenjang_pendidikan]', '$_POST[bidang_keilmuan]', '$foto')"
    );
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

        <h1 class="text-2xl font-bold mb-4">Tambah Data Dosen</h1>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">

            <input name="nidn" class="border p-2 w-full rounded" placeholder="NIDN">

            <input name="nama_dosen" class="border p-2 w-full rounded" placeholder="Nama Dosen">

            <input type="date" name="tgl_mulai_tugas" class="border p-2 w-full rounded">

            <select name="jenjang_pendidikan" class="border p-2 w-full rounded">
                <option value="">Pilih Jenjang Pendidikan</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
                <option value="Profesor">Profesor</option>
            </select>

            <input name="bidang_keilmuan" class="border p-2 w-full rounded" placeholder="Bidang Keilmuan">

            <input type="file" name="foto" class="border p-2 w-full rounded">

            <button name="simpan" class="bg-green-600 text-white px-4 py-2 rounded-lg">Simpan</button>

            <a href="index.php" class="text-blue-600">Kembali</a>

        </form>

    </div>

</body>

</html>