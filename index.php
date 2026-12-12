
<?php
session_start();
require_once 'Mahasiswa.php';

if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$cari = trim($_GET['cari'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Nilai Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Sistem Pengelolaan Nilai Mahasiswa</h2>
    <p class="subtitle">Aplikasi Pengolahan Nilai Mahasiswa</p>

    <div class="card">
        <h3>Input Data Mahasiswa</h3>

        <?php if ($pesan != ''): ?>
            <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form action="proses.php" method="POST">
            <div class="form-grid">
                <div>
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama" placeholder="Masukkan nama" required>
                </div>

                <div>
                    <label>NIM</label>
                    <input type="text" name="nim" placeholder="Masukkan NIM" required>
                </div>

                <div>
                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas" min="0" max="100" required>
                </div>

                <div>
                    <label>Nilai UTS</label>
                    <input type="number" name="uts" min="0" max="100" required>
                </div>

                <div>
                    <label>Nilai UAS</label>
                    <input type="number" name="uas" min="0" max="100" required>
                </div>
            </div>

            <button type="submit">Simpan Data</button>
        </form>
    </div>

    <div class="card">
        <h3>Data Nilai Mahasiswa</h3>

        <form method="GET">
            <div class="form-grid">
                <div>
                    <input type="text" name="cari"
                        placeholder="Cari nama atau NIM..."
                        value="<?= htmlspecialchars($cari) ?>">
                </div>
                <div>
                    <button type="submit">Cari Mahasiswa</button>
                    <a href="index.php">Reset</a>
                </div>
            </div>
        </form>

        <br>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $nomor = 1;
                $ditemukan = false;

                foreach ($_SESSION['mahasiswa'] as $i => $m):

                    $cocok = stripos($m['nama'], $cari) !== false ||
                             stripos($m['nim'], $cari) !== false;

                    if ($cocok):
                        $ditemukan = true;
                ?>

                    <tr>
                        <td><?= $nomor++ ?></td>
                        <td><?= htmlspecialchars($m['nama']) ?></td>
                        <td><?= htmlspecialchars($m['nim']) ?></td>
                        <td><?= $m['tugas'] ?></td>
                        <td><?= $m['uts'] ?></td>
                        <td><?= $m['uas'] ?></td>
                        <td><?= number_format($m['nilai'], 2) ?></td>
                        <td><?= $m['grade'] ?></td>
                        <td><?= $m['status'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $i ?>">Edit</a> |
                            <a class="hapus"
                               href="hapus.php?id=<?= $i ?>"
                               onclick="return confirm('Yakin ingin menghapus data?')">
                               Hapus
                            </a>
                        </td>
                    </tr>

                <?php
                    endif;
                endforeach;

                if (!$ditemukan):
                ?>
                    <tr>
                        <td colspan="10">Data mahasiswa tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
