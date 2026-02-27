<?php
$conn = mysqli_connect("localhost", "root", "", "spp");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data) {
    global $conn;

    $id = htmlspecialchars($data["id"]);
    $nama = htmlspecialchars($data["nama"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    $nis = htmlspecialchars($data["nis"]);

    $gambar = upload();
    if (!$gambar) {
         echo "<script>alert('Foto gagal diupload');</script>";
        return false;
    }

    $query = "INSERT INTO nama (`ID`, `Nama siswa`, `Jurusan`, `Nis`, `Foto`)
              VALUES ('$id', '$nama', '$jurusan', '$nis', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM nama WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;

    $id = htmlspecialchars($data["ID"]);
    $nama = htmlspecialchars($data["nama"]);
    $jurusan = htmlspecialchars($data["Jurusan"]);
    $nis = htmlspecialchars($data["Nis"]);

    $gambar = upload();
    if(!$gambar){
        return false;
    }

    $query = "UPDATE nama SET
              `Nama siswa` = '$nama',
              `Foto` = '$gambar',
              `Jurusan` = '$jurusan',
              `Nis` = '$nis'
              WHERE `ID` = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function upload() {
    $namaFile = $_FILES['Foto']['name'];  
    $tmpName  = $_FILES['Foto']['tmp_name'];

    if ($namaFile == '') return false;
    
    $namaFileBaru = uniqid() . '-' . $namaFile;

    move_uploaded_file($tmpName, "img/" . $namaFileBaru);

    return $namaFileBaru;
}

function bayar($data){
    global $conn;

    $id = $data["id_siswa"];
    $tanggal = $data["tanggal"];
    $jumlah = $data["jumlah"];

    $query = "INSERT INTO pembayaran VALUES('', '$id', '$tanggal', '$jumlah')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function totalBayar($id){
    global $conn;

    $result = mysqli_query($conn,
        "SELECT SUM(jumlah) as total FROM pembayaran WHERE id_siswa = $id"
    );

    $row = mysqli_fetch_assoc($result);

    return $row['total'] ? $row['total'] : 0;
}
