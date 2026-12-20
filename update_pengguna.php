
<?php
require_once "config/koneksi.php";

$pesan = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID pengguna tidak valid.");
}

// Mengambil data pengguna berdasarkan ID
$stmt = $pdo->prepare(
    "SELECT * FROM pengguna WHERE id_pengguna = :id"
);
$stmt->execute([":id" => $id]);

$pengguna = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pengguna) {
    die("Data pengguna tidak ditemukan.");
}

$nama = $pengguna["nama"];
$email = $pengguna["email"];

// Proses perubahan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || $email === "") {
        $pesan = "Nama dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } else {
        try {
            $sql = "UPDATE pengguna
                    SET nama = :nama, email = :email
                    WHERE id_pengguna = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nama" => $nama,
                ":email" => $email,
                ":id" => $id
            ]);

            header("Location: index.php?status=update_berhasil");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $pesan = "Email sudah digunakan pengguna lain.";
            } else {
                $pesan = "Terjadi kesalahan saat memperbarui data.";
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

    <title>Edit Pengguna - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-warning text-dark p-3">
                    <h4 class="mb-0">Edit Pengguna</h4>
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
                                required
                            >
                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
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
