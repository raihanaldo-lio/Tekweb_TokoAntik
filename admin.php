<?php 
include 'koneksi.php'; 

// Query Hapus Data
if(isset($_GET['hapus'])){
    $id_barang = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id_barang='$id_barang'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='admin.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Maroon Antik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard Admin</h2>
            <a href="index.php" class="btn btn-outline-secondary">Kembali ke Home</a>
        </div>
        <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Barang Antik</a>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Nama Barang</th><th>Harga</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM produk");
                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_barang'] ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="admin.php?hapus=<?= $row['id_barang'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>