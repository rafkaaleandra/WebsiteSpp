<?php
require 'functions.php';

$id = $_GET["id"];
$sis = query("SELECT * FROM nama WHERE id = $id")[0];

if (isset($_POST["submit"])) {

    if (ubah($_POST) > 0) { 
        echo "
        <script>
        alert('Data Berhasil Diubah!');
        document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data Gagal Diubah!');
        document.location.href = 'index.php';
        </script>
        ";
    }
}
?>
 <link rel="stylesheet" href="ui.css">

<!DOCTYPE html>
<html>
    <head>
        <title>Ubah Data Siswa</title>

        <link rel="stylesheet" href="ui.css">

    </head>
    <body>
        <div class="center">

        <h1>Ubah Data Siswa</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="ID" value="<?= $sis["ID"]; ?>">
           
                    <label for="ID">ID :</label><br>
                    <input type="text" value="<?= $sis["ID"]; ?>" disabled><br><br>
                
                    <label for="nama">Nama siswa :</label><br>
                    <input type="text" name="nama" id="nama" value="<?= $sis['Nama siswa']; ?>" required><br><br>
              
                    <label for="Jurusan">Jurusan :</label><br>
                    <input type="text" name="Jurusan" id="Jurusan" value="<?= $sis['Jurusan']; ?>" required><br><br>
               
                    <label for="NIS">NIS :</label><br>
                    <input type="text" name="Nis" id="Nis" value="<?= $sis['Nis']; ?>" required><br><br>

                    <label for="Foto">Foto :</label><br>
                    <input type="file" name="Foto" required><br><br>
              
                    <button type="submit" name="submit" id="ubah">Ubah Data!</button>
                
        </form>

        <a href="index.php">Kembali</a>

</div>