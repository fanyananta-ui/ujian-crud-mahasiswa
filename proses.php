<?php
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if($id == "") { // PROSES TAMBAH
        $nama_baru = time() . "_" . $foto;
        move_uploaded_file($tmp, "uploads/" . $nama_baru);
        mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, jurusan, foto) VALUES ('$nim', '$nama', '$jurusan', '$nama_baru')");
    } else { // PROSES EDIT
        if($foto != "") {
            $nama_baru = time() . "_" . $foto;
            move_uploaded_file($tmp, "uploads/" . $nama_baru);
            mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', foto='$nama_baru' WHERE id=$id");
        } else {
            mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id=$id");
        }
    }
    header("location:index.php");
}
?>