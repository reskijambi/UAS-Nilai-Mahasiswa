
<?php
session_start();

if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;

if (!isset($_SESSION['mahasiswa'][$id])) {
    $_SESSION['pesan'] = "Data mahasiswa tidak ditemukan!";
    header("Location: index.php");
    exit;
}

$data = $_SESSION['mahasiswa'][$id];

// PROSES UPDATE
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    if ($nama == "" || $nim == "") {
        $pesan = "Nama dan NIM wajib diisi!";
    } elseif (
        !is_numeric($tugas) ||
        !is_numeric($uts) ||
        !is_numeric($uas)
    ) {
        $pesan = "Nilai harus berupa angka!";
    } elseif (
        $tugas < 0 || $tugas > 100 ||
        $uts < 0 || $uts > 100 ||
        $uas < 0 || $uas > 100
    ) {
        $pesan = "Nilai harus antara 0 sampai 100!";
    } else {

        // Hitung ulang nilai
        require_once 'Mahasiswa.php';

        $mahasiswa = new Mahasiswa(
            $nama, $nim, $tugas, $uts, $uas
        );

        $_SESSION['mahasiswa'][$id] = $mahasiswa->getData();

        $_SESSION['pesan'] = "Data mahasiswa berhasil diperbarui!";

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card">
        <h2>Edit Data Mahasiswa</h2>
        <p class="subtitle">Perbarui informasi dan nilai mahasiswa.</p>

        <?php if (isset($pesan)): ?>
            <p class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-grid">

                <div>
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama"
                        value="<?= htmlspecialchars($data['nama']) ?>"
                        required>
                </div>

                <div>
                    <label>NIM</label>
                    <input type="text" name="nim"
                        value="<?= htmlspecialchars($data['nim']) ?>"
                        required>
                </div>

                <div>
                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas"
                        min="0" max="100"
                        value="<?= htmlspecialchars((string)$data['tugas']) ?>"
                        required>
                </div>

                <div>
                    <label>Nilai UTS</label>
                    <input type="number" name="uts"
                        min="0" max="100"
                        value="<?= htmlspecialchars((string)$data['uts']) ?>"
                        required>
                </div>

                <div>
                    <label>Nilai UAS</label>
                    <input type="number" name="uas"
                        min="0" max="100"
                        value="<?= htmlspecialchars((string)$data['uas']) ?>"
                        required>
                </div>

            </div>

            <button type="submit" name="update">
                Simpan Perubahan
            </button>

            <a href="index.php" style="margin-left:15px;">
                Kembali
            </a>

        </form>
    </div>

</div>

</body>
</html>
