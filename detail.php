<?php 
include 'koneksi.php'; 
// Ngambil ID barang dari URL yang diklik
$id_barang = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_barang='$id_barang'");
$row = mysqli_fetch_assoc($query);

// Kalau misal datanya gak ada
if(!$row) {
    echo "<script>alert('Barang tidak ditemukan!'); window.location='katalog.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?= $row['nama_barang'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="index.php">Maroon Antik</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="katalog.php">Katalog Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Admin Dashboard</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow border-0">
            <div class="row g-0">
                <!-- Bagian Kiri buat Foto -->
                <div class="col-md-5">
                    <img src="<?= $row['url_gambar'] ?>" class="img-fluid rounded-start" alt="<?= $row['nama_barang'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <!-- Bagian Kanan buat Detail -->
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <h2 class="card-title fw-bold mb-3"><?= $row['nama_barang'] ?></h2>
                        <h3 class="text-success mb-4">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h3>
                        
                        <h5 class="fw-semibold">Deskripsi Produk:</h5>
                        <!-- Deskripsi tampil full -->
                        <p class="card-text text-muted" style="white-space: pre-wrap; line-height: 1.8;"><?= $row['deskripsi'] ?></p>
                        
                        <div class="mt-5">
                            <a href="katalog.php" class="btn btn-secondary px-4 me-2">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>