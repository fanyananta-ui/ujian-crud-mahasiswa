<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        img { width: 50px; height: 50px; object-fit: cover; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; color: white; }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="form.php" style="background: green; color: white; padding: 8px; text-decoration: none;">+ Tambah Data</a><br><br>
    
    <table>
        <tr>
            <th>Foto</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
        while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><img src="uploads/<?php echo $row['foto']; ?>"></td>
                <td><?php echo $row['nim']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['jurusan']; ?></td>
                <td>
                    <a href="form.php?id=<?php echo $row['id']; ?>" style="color: blue;">Edit</a> | 
                    <a href="hapus.php?id=<?php echo $row['id']; ?>" style="color: red;" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>