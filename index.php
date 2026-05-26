<?php
include 'config.php';

// Pastikan session sudah aktif (jika config.php belum menyalakannya)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================================
// ===================== BACKEND =======================
// =====================================================

// Cek login
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek role
if ($_SESSION['role'] != 'guru') {
    header("Location: laporan.php");
    exit;
}

$mode = $_GET['mode'] ?? 'view';
$tgl  = date("Y-m-d");

// ===================== PROSES SIMPAN ABSENSI =====================
if (isset($_POST['simpan'])) {

    foreach ($_POST['status'] as $id => $status) {
        $ket = $_POST['ket'][$id] ?? '';

        // Menggunakan $conn (bukan $nama) sesuai dengan isi config.php
        $stmt_cek = $conn->prepare("SELECT id_siswa FROM absensi WHERE id_siswa = ? AND tanggal = ?");
        $stmt_cek->bind_param("is", $id, $tgl);
        $stmt_cek->execute();
        $res_cek = $stmt_cek->get_result();

        if ($res_cek->num_rows > 0) {
            // UPDATE data
            $stmt_update = $conn->prepare("UPDATE absensi SET status = ?, keterangan = ? WHERE id_siswa = ? AND tanggal = ?");
            $stmt_update->bind_param("ssis", $status, $ket, $id, $tgl);
            $stmt_update->execute();
            $stmt_update->close();
        } else {
            // INSERT data baru
            $stmt_insert = $conn->prepare("INSERT INTO absensi (id_siswa, tanggal, status, keterangan) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("isss", $id, $tgl, $status, $ket);
            $stmt_insert->execute();
            $stmt_insert->close();
        }
        $stmt_cek->close();
    }

    header("Location: index.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Absensi Siswa - SMKN 1 Jakarta</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f1f5f9;
    color: #334155;
    padding: 30px 10px;
}

/* ===== CONTAINER ===== */
.container {
    max-width: 1100px;
    margin: 0 auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
}

/* ===== JUDUL ===== */
.judul {
    text-align: center;
    margin-bottom: 30px;
}

.judul h2 {
    color: #1e293b;
    font-size: 24px;
    letter-spacing: 0.5px;
}

.judul h4 {
    color: #64748b;
    font-weight: 500;
    margin-top: 5px;
}

/* ===== ACTION BUTTON ===== */
.action {
    margin: 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.btn {
    display: inline-flex;
    align-items: center;
    background: #2563eb;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #64748b;
}

.btn-secondary:hover {
    background: #475569;
}

.btn-success {
    background: #16a34a;
}

.btn-success:hover {
    background: #15803d;
}

/* ===== TABLE ===== */
.table-responsive {
    overflow-x: auto;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 14px 16px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
    transition: background-color 0.3s ease, color 0.3s ease;
}

th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
}

/* ===== WARNA DINAMIS ABSENSI ===== */
tr.row-hadir td {
    background-color: #ecfdf5 !important;
    color: #065f46;
}

tr.row-tidak-hadir td {
    background-color: #fef2f2 !important;
    color: #991b1b;
}

/* Form Inputs */
input[type=text] {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    outline: none;
    transition: border-color 0.2s;
}

input[type=text]:focus {
    border-color: #2563eb;
}

input[type=text]:disabled {
    background: #f1f5f9;
    border-color: #e2e8f0;
    color: #94a3b8;
}

input[type=radio] {
    transform: scale(1.2);
    cursor: pointer;
}

.hapus {
    background: #ef4444;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: background 0.2s;
}

.hapus:hover {
    background: #dc2626;
}
</style>
</head>

<body>

<div class="container">

    <?php if (isset($_GET['success'])): ?>
    <script>
        alert("Absensi berhasil disimpan!");
        window.location.href = "index.php";
    </script>
    <?php endif; ?>

    <div class="judul">
        <h2>ABSENSI SISWA</h2>
        <h4>SMK NEGERI 1 JAKARTA</h4>
    </div>

    <div class="action">
        <div>
            <?php if ($mode == 'edit'): ?>
                <a href="tambah.php" class="btn">Tambah Siswa</a>
            <?php endif; ?>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>

    <form method="POST">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="text-align: left;">Nama</th>
                        <th>NISN</th>
                        <th>Hadir</th>
                        <th>Sakit</th>
                        <th>Izin</th>
                        <th>Alpa</th>
                        <th style="width: 25%;">Keterangan</th>
                        <?php if ($mode == 'edit'): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mengubah $nama->query menjadi $conn->query
                    $data = $conn->query("
                        SELECT siswa.id, siswa.nama, siswa.nisn, absensi.status, absensi.keterangan
                        FROM siswa
                        LEFT JOIN absensi ON siswa.id = absensi.id_siswa AND absensi.tanggal = '$tgl'
                        ORDER BY siswa.nama ASC
                    ");

                    $isDisabled = ($mode != 'edit') ? 'disabled' : '';
                    $no = 1;

                    while ($d = $data->fetch_assoc()):
                        $status = $d['status'];
                        
                        $rowClass = '';
                        if ($status == 'hadir') {
                            $rowClass = 'row-hadir';
                        } elseif (in_array($status, ['sakit', 'izin', 'alpa'])) {
                            $rowClass = 'row-tidak-hadir';
                        }
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td style="color: #64748b; font-weight: 500;"><?= $no ?></td>
                        
                        <td style="text-align: left; font-weight: 500;"><?= htmlspecialchars($d['nama']) ?></td>
                        <td style="color: #64748b;"><?= htmlspecialchars($d['nisn']) ?></td>

                        <td><input type="radio" class="radio-status" name="status[<?= $d['id'] ?>]" value="hadir" <?= ($status=='hadir')?'checked':'' ?> <?= $isDisabled ?> <?= ($mode == 'edit') ? 'required' : '' ?>></td>
                        <td><input type="radio" class="radio-status" name="status[<?= $d['id'] ?>]" value="sakit" <?= ($status=='sakit')?'checked':'' ?> <?= $isDisabled ?>></td>
                        <td><input type="radio" class="radio-status" name="status[<?= $d['id'] ?>]" value="izin" <?= ($status=='izin')?'checked':'' ?> <?= $isDisabled ?>></td>
                        <td><input type="radio" class="radio-status" name="status[<?= $d['id'] ?>]" value="alpa" <?= ($status=='alpa')?'checked':'' ?> <?= $isDisabled ?>></td>

                        <td>
                            <input type="text" name="ket[<?= $d['id'] ?>]" value="<?= htmlspecialchars($d['keterangan'] ?? '') ?>" placeholder="Catatan..." <?= $isDisabled ?>>
                        </td>

                        <?php if ($mode == 'edit'): ?>
                        <td>
                            <a href="hapus.php?id=<?= $d['id'] ?>" class="hapus" onclick="return confirm('Hapus data siswa <?= htmlspecialchars($d['nama']) ?>?')">
                                Hapus
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php 
                    $no++; 
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>

        <div class="action" style="justify-content: flex-end; gap: 10px;">
            <?php if ($mode == 'edit'): ?>
                <a href="index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" name="simpan" class="btn btn-success">Simpan Absensi</button>
            <?php else: ?>
                <a href="index.php?mode=edit" class="btn">Edit Absensi</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const radios = document.querySelectorAll('.radio-status');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            const row = this.closest('tr');
            row.classList.remove('row-hadir', 'row-tidak-hadir');

            if (this.value === 'hadir') {
                row.classList.add('row-hadir');
            } else {
                row.classList.add('row-tidak-hadir');
            }
        });
    });
});
</script>

</body>
</html>