
<?php
require_once "config/koneksi.php";

// Mengambil jenis data dan ID dari URL
$jenis = $_GET["jenis"] ?? "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Validasi ID
if (!$id || $id <= 0) {
    die("ID data tidak valid.");
}

try {

    // Menghapus data pengguna
    if ($jenis === "pengguna") {

        $sql = "DELETE FROM pengguna WHERE id_pengguna = :id";

    // Menghapus data produk
    } elseif ($jenis === "produk") {

        $sql = "DELETE FROM produk WHERE id_produk = :id";

    } else {
        die("Jenis data tidak valid.");
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);

    if ($stmt->rowCount() > 0) {
        header("Location: index.php?status=hapus_berhasil");
        exit;
    } else {
        die("Data tidak ditemukan atau sudah dihapus.");
    }

} catch (PDOException $e) {
    die("Terjadi kesalahan saat menghapus data.");
}
?>
