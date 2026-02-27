<?php
require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>

<link rel="stylesheet" href="ui.css">

</head>
<body>
    <div class="center">
    <h1>Tambah Data Siswa</h1>
    
    <form action="" method="post" enctype="multipart/form-data">
        <label>ID</label><br>
        <input type="text" name="id" required><br><br>

    <label>Nama Siswa</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jurusan</label><br>
    <input type="text" name="jurusan" required><br><br>

    <label>NIS</label><br>
    <input type="text" name="nis" required><br><br>
    
    <label>Foto</label><br>
    <input type="file" name="Foto" required><br><br>
    
    <button type="submit" name="submit" id="submit">Tambah</button>
</form>

<a href="index.php">Kembali</a>
</div>

</body>
</html>
