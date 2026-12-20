
<?php

$errors = [];
$id_kamar = "";
$nomor_kamar = "";
$harga_sewa = "";
$keterangan = "";
$created_at = date('Y-m-d H:i:s');


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_kamar = trim($_POST["id_kamar"] ?? "");
    $nomor_kamar = trim($_POST["nomor_kamar"] ?? "");
    $harga_sewa = trim($_POST["harga_sewa"] ?? "");
    $keterangan = trim($_POST["keterangan"] ?? "");
    $created_at = trim($_POST["created_at"] ?? "");

    // Validasi
    if ($id_kamar === "") {
        $errors[] = "ID Kamar wajib diisi.";
    }

    if ($nomor_kamar === "") {
        $errors[] = "Nomor Kamar wajib diisi.";
    }

    if ($harga_sewa === "") {
        $errors[] = "Harga Sewa wajib diisi.";
    } else {
        $harga_sewa = floatval($harga_sewa);
        if ($harga_sewa <= 0) {
            $errors[] = "Harga Sewa harus berupa angka positif.";
        }
    }

    if ($keterangan === "") {
        $errors[] = "Keterangan wajib diisi.";
    }
    
    if ($created_at === "") {
        $errors[] = "Tanggal dibuat wajib diisi.";
    } else {
        $created_at = date('Y-m-d H:i:s', strtotime($created_at));
    }

    // Simpan data
    if (empty($errors)) {

        $sql = 'INSERT INTO kamar (id_kamar, nomor_kamar, harga_sewa, keterangan, created_at)
                VALUES (:id_kamar, :nomor_kamar, :harga_sewa, :keterangan, :created_at)';

        try {
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'id_kamar'    => $id_kamar,
                'nomor_kamar' => $nomor_kamar,
                'harga_sewa'  => $harga_sewa,
                'keterangan'  => $keterangan !== '' ? $keterangan : null,
                'created_at'  => $created_at,
            ]);

            header("Location: index.php?page=kamar&status=sukses");
            exit;

        } catch (PDOException $e) {

            // Duplicate entry
            if ($e->getCode() === '23000') {
                $errors[] = "ID Kamar sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}
?>

<div class="page-container">

    <div class="page-heading">
        <div>
            <h2>Tambah Kamar</h2>
            <p>Tambahkan data kamar baru.</p>
        </div>
    </div>

    <div class="form-container">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=tambah_kamar" method="POST">

            <div class="form-group">
                <label for="id_kamar">ID Kamar</label>
                <input
                    type="text"
                    id="id_kamar"
                    name="id_kamar"
                    value="<?= htmlspecialchars($id_kamar) ?>"
                    placeholder="Contoh: 1"
                    maxlength="20"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nomor_kamar">Nomor Kamar</label>
                <input
                    type="text"
                    id="nomor_kamar"
                    name="nomor_kamar"
                    value="<?= htmlspecialchars($nomor_kamar) ?>"
                    placeholder="Contoh: A01"
                    maxlength="10"
                    required
                >
            </div>

            <div class="form-group">
                <label for="harga_sewa">Harga Sewa</label>
                <input
                    type="number"
                    id="harga_sewa"
                    name="harga_sewa"
                    value="<?= htmlspecialchars($harga_sewa) ?>"
                    placeholder="Contoh: 100000"
                    step="1000"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    placeholder="Masukkan keterangan kamar"
                    maxlength="255"
                ><?= htmlspecialchars($keterangan) ?>
           
            </div>

            <div class="form-group">
                <label for="created_at">Created At</label>
                <input
                    type="datetime-local"
                    id="created_at"
                    name="created_at"
                    value="<?= htmlspecialchars($created_at) ?>"
                    step="1"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=kamar"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>
