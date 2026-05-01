<?php 
include 'koneksi.php'; 
$id_barang = $_GET['id'];
// Ganti WHERE id jadi WHERE id_barang
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_barang='$id_barang'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $desk = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $url = $_POST['url_gambar'];

    // Ganti WHERE id jadi WHERE id_barang
    mysqli_query($koneksi, "UPDATE produk SET nama_barang='$nama', deskripsi='$desk', harga='$harga', url_gambar='$url' WHERE id_barang='$id_barang'");
    echo "<script>alert('Data berhasil diupdate!'); window.location='admin.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="col-md-6 mx-auto card p-4 shadow">
            <h3>Edit Barang Antik</h3>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" required><?= $row['deskripsi'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>URL Gambar</label>
                    <input type="text" name="url_gambar" class="form-control" value="<?= $row['url_gambar'] ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-success w-100">Update Produk</button>
                <a href="admin.php" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>