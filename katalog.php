<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Maroon Antik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Maroon Antik</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="katalog.php">Katalog Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Admin Dashboard</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Katalog Barang Antik</h2>
        <div class="row">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM produk");
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= $row['url_gambar'] ?>" class="card-img-top" alt="Gambar Antik" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $row['nama_barang'] ?></h5>
                        <!-- text-truncate biar rapi di awal -->
                        <p class="card-text text-truncate"><?= $row['deskripsi'] ?></p>
                        <h6 class="text-success mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h6>
                        <!-- Tombol buat nge-link ke halaman detail -->
                        <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-outline-primary mt-auto">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>