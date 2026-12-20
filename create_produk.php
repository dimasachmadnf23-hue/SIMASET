
<?php
require_once "config/koneksi.php";

$pesan = "";
$nama_produk = "";
$harga = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_produk = trim($_POST["nama_produk"] ?? "");
    $harga = trim($_POST["harga"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if ($nama_produk === "" || $harga === "" || $stok === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (
        !ctype_digit($harga) ||
        !ctype_digit($stok)
    ) {
        $pesan = "Harga dan stok harus berupa bilangan bulat.";
    } else {
        try {
            $sql = "INSERT INTO produk (nama_produk, harga, stok)
                    VALUES (:nama_produk, :harga, :stok)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nama_produk" => $nama_produk,
                ":harga" => $harga,
                ":stok" => $stok
            ]);

            header("Location: index.php?status=produk_berhasil");
            exit;

        } catch (PDOException $e) {
            $pesan = "Terjadi kesalahan saat menyimpan produk.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0">Tambah Produk</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($pesan !== ""): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label">
                                Nama Produk
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_produk"
                                name="nama_produk"
                                value="<?= htmlspecialchars($nama_produk) ?>"
                                placeholder="Masukkan nama produk"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">
                                Harga
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="harga"
                                name="harga"
                                min="0"
                                step="1"
                                value="<?= htmlspecialchars($harga) ?>"
                                placeholder="Masukkan harga produk"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">
                                Stok
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="stok"
                                name="stok"
                                min="0"
                                step="1"
                                value="<?= htmlspecialchars($stok) ?>"
                                placeholder="Masukkan jumlah stok"
                                required
                            >
                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="index.php" class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

            <p class="text-center text-muted mt-3">
                SIMASET - Sistem Manajemen Aset
            </p>

        </div>
    </div>

</div>

</body>
</html>
