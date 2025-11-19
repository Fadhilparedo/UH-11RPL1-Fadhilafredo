<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=s, initial-scale=1.0">
    <title>Data Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-3xl font-bold mb-4">Data Dosen</h1>
        <form method="GET" class="flex mb-4 gap-2">
            <input type="text" name="cari" placeholder="Cari nama..." class="border rounded-lg px-3 py-2 w-full">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Cari</button>
        </form>
        <a href="tambah.php" class="bg-green-600 text-white px-4 py-2 rounded-lg inline-block mb-4">+ Tambah Data</a>
        <table class="w-full border-collapse">
            <tr class="bg-gray-200 text-left">
                <th class="p-2 border">NIDN</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Tgl Mulai Tugas</th>
                <th class="p-2 border">Jenjang Pendidikan</th>
                <th class="p-2 border">Bidang Keilmuan</th>
                <th class="p-2 border">Foto</th>
                <th class="p-2 border">Aksi</th>
            </tr>
            <?php
            $cari = isset($_GET['cari']) ? $_GET['cari'] : '';
            $sql = "SELECT * FROM tbl_narnaanda WHERE nama_dosen LIKE '%$cari%' ORDER BY id DESC";
            $query = mysqli_query($koneksi, $sql);
            while ($d = mysqli_fetch_array($query)) {
            ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-2 border"><?= $d['nidn'] ?></td>
                    <td class="p-2 border"><?= $d['nama_dosen'] ?></td>
                    <td class="p-2 border"><?= $d['tgl_mulai_tugas'] ?></td>
                    <td class="p-2 border"><?= $d['jenjang_pendidikan'] ?></td>
                    <td class="p-2 border"><?= $d['bidang_keilmuan'] ?></td>
                    <td class="p-2 border">
                        <?php if ($d['foto_dosen']) { ?>
                            <img src="uploads/<?= $d['foto_dosen'] ?>" class="w-16 rounded">
                        <?php } ?>
                    </td>
                    <td class="p-2 border">
                        <a href="detail.php?id=<?= $d['id'] ?>" class="text-blue-600">Detail</a> |
                        <a href="edit.php?id=<?= $d['id'] ?>" class="text-yellow-600">Edit</a> |
                        <a href="hapus.php?id=<?= $d['id'] ?>" class="text-red-600">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>