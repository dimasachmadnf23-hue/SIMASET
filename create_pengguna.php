
<?php
require_once "config/koneksi.php";

$pesan = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || $email === "") {
        $pesan = "Nama dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } else {
        try {
            $sql = "INSERT INTO pengguna (nama, email)
                    VALUES (:nama, :email)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nama" => $nama,
                ":email" => $email
            ]);

            header("Location: index.php?status=berhasil");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $pesan = "Email sudah terdaftar.";
            } else {
                $pesan = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0">Tambah Pengguna</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($pesan !== ""): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($nama) ?>"
                                placeholder="Masukkan nama pengguna"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($email) ?>"
                                placeholder="Masukkan alamat email"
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
