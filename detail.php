<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tbl_narnaanda WHERE id='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 shadow">
                <?php if ($data['foto_dosen']) { ?>
                    <img src="uploads/<?= $data['foto_dosen'] ?>" class="w-full h-full object-cover">
                <?php } else { ?>
                    <div class="w-full h-full flex items-center justify-center text-gray-500">No Photo</div>
                <?php } ?>
            </div>
            <div>
                <h1 class="text-3xl font-bold"><?= $data['nama_dosen'] ?></h1>
                <p class="text-gray-500 text-sm">NIDN: <?= $data['nidn'] ?></p>
            </div>
        </div>
        <div class="space-y-3">
            <div class="p-3 border rounded-lg">
                <span class="text-gray-500 text-sm">Tanggal Mulai Tugas</span>
                <p class="font-semibold"><?= $data['tgl_mulai_tugas'] ?></p>
            </div>
            <div class="p-3 border rounded-lg">
                <span class="text-gray-500 text-sm">Jenjang Pendidikan</span>
                <p class="font-semibold"><?= $data['jenjang_pendidikan'] ?></p>
            </div>
            <div class="p-3 border rounded-lg">
                <span class="text-gray-500 text-sm">Bidang Keilmuan</span>
                <p class="font-semibold"><?= $data['bidang_keilmuan'] ?></p>
            </div>
        </div>
        <div class="mt-6">
            <a href="index.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Kembali</a>
        </div>
    </div>
</body>
</html>