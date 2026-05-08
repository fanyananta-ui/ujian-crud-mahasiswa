<?php 
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$nim = $nama = $jurusan = "";

if($id) {
    $res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $data = mysqli_fetch_assoc($res);
    $nim = $data['nim']; $nama = $data['nama']; $jurusan = $data['jurusan'];
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Form Mahasiswa</h2>
    <form action="proses.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        NIM: <br><input type="text" name="nim" value="<?php echo $nim; ?>" required><br>
        Nama: <br><input type="text" name="nama" value="<?php echo $nama; ?>" required><br>
        Jurusan: <br><input type="text" name="jurusan" value="<?php echo $jurusan; ?>" required><br>
        Foto: <br><input type="file" name="foto"><br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>