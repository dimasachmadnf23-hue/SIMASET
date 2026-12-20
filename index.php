
<?php
require_once "config/koneksi.php";

// Mengambil seluruh data pengguna
$stmt_pengguna = $pdo->query("SELECT * FROM pengguna ORDER BY id_pengguna ASC");
$data_pengguna = $stmt_pengguna->fetchAll(PDO::FETCH_ASSOC);

// Mengambil seluruh data produk
$stmt_produk = $pdo->query("SELECT * FROM produk ORDER BY id_produk ASC");
$data_produk = $stmt_produk->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET - Sistem Manajemen Aset</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="text-center mb-4">
        <h1>SIMASET</h1>
        <h5 class="text-muted">Sistem Manajemen Aset</h5>
    </div>

    <!-- Data Pengguna -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Pengguna</h5>
            <a href="create_pengguna.php" class="btn btn-light btn-sm">
                + Tambah Pengguna
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID Pengguna</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (count($data_pengguna) > 0): ?>
                        <?php foreach ($data_pengguna as $pengguna): ?>
                        <tr>
                            <td><?= htmlspecialchars($pengguna['id_pengguna']) ?></td>
                            <td><?= htmlspecialchars($pengguna['nama']) ?></td>
                            <td><?= htmlspecialchars($pengguna['email']) ?></td>
                            <td>
                                <a href="update_pengguna.php?id=<?= (int)$pengguna['id_pengguna'] ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="hapusData('pengguna', <?= (int)$pengguna['id_pengguna'] ?>)">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data pengguna.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Data Produk -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Produk</h5>
            <a href="create_produk.php" class="btn btn-light btn-sm">
                + Tambah Produk
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (count($data_produk) > 0): ?>
                        <?php foreach ($data_produk as $produk): ?>
                        <tr>
                            <td><?= htmlspecialchars($produk['id_produk']) ?></td>
                            <td><?= htmlspecialchars($produk['nama_produk']) ?></td>
                            <td>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($produk['stok']) ?></td>
                            <td>
                                <a href="update_produk.php?id=<?= (int)$produk['id_produk'] ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="hapusData('produk', <?= (int)$produk['id_produk'] ?>)">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Konfirmasi sebelum menghapus data
function hapusData(jenis, id) {
    Swal.fire({
        title: 'Apakah kamu yakin?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete.php?jenis=' + jenis + '&id=' + id;
        }
    });
}

// Notifikasi setelah proses CRUD
const status = new URLSearchParams(window.location.search).get('status');

const notifikasi = {
    'berhasil': 'Pengguna berhasil ditambahkan.',
    'produk_berhasil': 'Produk berhasil ditambahkan.',
    'update_berhasil': 'Pengguna berhasil diperbarui.',
    'update_produk_berhasil': 'Produk berhasil diperbarui.',
    'hapus_berhasil': 'Data berhasil dihapus.'
};

if (status && notifikasi[status]) {
    Swal.fire({
        title: 'Berhasil!',
        text: notifikasi[status],
        icon: 'success'
    });

    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>
