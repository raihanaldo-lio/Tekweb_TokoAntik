<?php 
include 'koneksi.php'; 
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_barang'];
    $desk = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $url = $_POST['url_gambar'];

    $query = "INSERT INTO produk (nama_barang, deskripsi, harga, url_gambar) VALUES ('$nama', '$desk', '$harga', '$url')";
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Berhasil tambah data!'); window.location='admin.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow">
                    <h3>Tambah Barang Antik</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>URL Gambar</label>
                            <input type="text" name="url_gambar" class="form-control" required placeholder="https://contoh.com/gambar.jpg">
                        </div>
                        <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Produk</button>
                        <a href="admin.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>