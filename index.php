<?php
require 'functions.php';
$spp = query("SELECT * FROM nama");
?>

<html>
    <head>
        <title>halaman admin</title>

    <link rel="stylesheet" href="ui.css">

</head>
<body>

<div class="center">

    <h1>Daftar Siswa</h1>
    <table border="1"cellpadding="10"cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama siswa</th>
            <th>Foto</th>
            <th>Jurusan</th>
            <th>Nis</th>
            <th>Tanggal</th>
            <th>Status Pembayaran</th>
             <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
        <?php $i = 1; ?>
        <?php foreach ( $spp as $row) : ?>
        <tr>
              <td><?= $i; ?></td>
        <td><?= $row["Nama siswa"]; ?></td>
        <td><img src="img/<?= $row['Foto']; ?>" width="95"></td>
        <td><?= $row["Jurusan"]; ?></td>
        <td><?= $row["Nis"]; ?></td>
        <td><?= $row["Tanggal"]; ?></td>
        <td><?= $row["Status Pembayaran"]; ?></td>
         <td>Rp <?= number_format(totalBayar($row["ID"])); ?></td>
       

        <td>
            <a href="Ubah.php?id=<?= $row["ID"]; ?>">ubah </a>
            <a href="hapus.php?id=<?= $row["ID"]; ?>" onclick="return confirm('YAKIN?');">Hapus</a>
        </td>
        </tr>
    <?php $i++; ?>
    <?php endforeach; ?>
       
    <a href="tambah.php">+ Tambah Data Siswa</a>

        </body>
        </html>
    

