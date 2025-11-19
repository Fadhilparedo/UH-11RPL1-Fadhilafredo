<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tbl_narnaanda WHERE id='$id'"));

if (isset($_POST['update'])) {
    $foto = $data['foto_dosen'];
    if ($_FILES['foto']['name'] != "") {
        $foto = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }
    mysqli_query(
        $koneksi,
        "UPDATE tbl_narnaanda SET 
        nidn='$_POST[nidn]',
        nama_dosen='$_POST[nama_dosen]',
        tgl_mulai_tugas='$_POST[tgl_mulai_tugas]',
        jenjang_pendidikan='$_POST[jenjang_pendidikan]',
        bidang_keilmuan='$_POST[bidang_keilmuan]',
        foto_dosen='$foto'
        WHERE id='$id'"
    );
    header("location:index.php");
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Data Dosen</h1>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input name="nidn" value="<?= $data['nidn'] ?>" class="border p-2 w-full rounded">
            <input name="nama_dosen" value="<?= $data['nama_dosen'] ?>" class="border p-2 w-full rounded">
            <input type="date" name="tgl_mulai_tugas" value="<?= $data['tgl_mulai_tugas'] ?>" class="border p-2 w-full rounded">
            <select name="jenjang_pendidikan" class="border p-2 w-full rounded">
                <option value="S1" <?= $data['jenjang_pendidikan'] == 'S1' ? 'selected' : '' ?>>S1</option>
                <option value="S2" <?= $data['jenjang_pendidikan'] == 'S2' ? 'selected' : '' ?>>S2</option>
                <option value="S3" <?= $data['jenjang_pendidikan'] == 'S3' ? 'selected' : '' ?>>S3</option>
                <option value="Profesor" <?= $data['jenjang_pendidikan'] == 'Profesor' ? 'selected' : '' ?>>Profesor</option>
            </select>
            <input name="bidang_keilmuan" value="<?= $data['bidang_keilmuan'] ?>" class="border p-2 w-full rounded">
            <input type="file" name="foto" class="border p-2 w-full rounded">
            <?php if ($data['foto_dosen']) { ?>
                <img src="uploads/<?= $data['foto_dosen'] ?>" class="w-24 rounded">
            <?php } ?>
            <button name="update" class="bg-yellow-600 text-white px-4 py-2 rounded-lg">Update</button>
            <a href="index.php" class="text-blue-600">Kembali</a>
        </form>
    </div>
</body>
</html>