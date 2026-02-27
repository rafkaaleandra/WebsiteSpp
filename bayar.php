<link rel="stylesheet" href="ui.css">

<?php
require 'functions.php';

$id = $_GET["id"];

if(isset($_POST["submit"])){
    if(bayar($_POST) > 0){
        echo "<script>
        alert('Pembayaran berhasil!');
        document.location.href='index.php';
        </script>";
    }
}
?>

<h1>Pembayaran SPP</h1>

<form method="post">
    <input type="hidden" name="id_siswa" value="<?= $id; ?>">

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" required><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" required><br><br>

    <button type="submit" name="submit">Bayar</button>
</form>

<a href="index.php">Kembali</a>
