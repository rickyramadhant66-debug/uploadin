<?php
// Memanggil file koneksi database terpusat
include 'config.php';

// cek login
if(!isset($_SESSION['login'])){
  header("Location: login.php");
  exit;
}

// khusus kesiswaan
if(empty($_SESSION['role']) || $_SESSION['role'] !== 'kesiswaan'){
  header("Location: index.php");
  exit;
}

// ambil tanggal
$tgl = isset($_GET['tgl']) ? $_GET['tgl'] : date("Y-m-d");
?>

<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f6f9;
}

h2 {
  text-align: center;
  margin: 20px;
}

.filter {
  text-align: center;
  margin-bottom: 20px;
}

table {
  width: 90%;
  margin: auto;
  border-collapse: collapse;
  background: white;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

th {
  background: #e9edf3;
  padding: 10px;
}

td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: center;
}

tr:hover {
  background: #f1f7ff;
}

/* STATUS */
.hadir { color: green; font-weight: bold; }
.sakit { color: orange; font-weight: bold; }
.izin  { color: blue; font-weight: bold; }
.alpa { color: red; font-weight: bold; }

/* BUTTON */
.btn {
  padding: 8px 20px;
  background: #4da3ff;
  color: white;
  text-decoration: none;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  display: inline-block;
}

.btn:hover {
  background: #2f80ed;
}

.top {
  width: 90%;
  margin: auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
</style>

<h2>LAPORAN ABSENSI SISWA</h2>

<div class="top">
  <form method="GET" class="filter">
    <input type="date" name="tgl" value="<?= htmlspecialchars($tgl) ?>">
    <button type="submit" class="btn">Tampilkan</button>
  </form>

  <a href="logout.php" class="btn">Logout</a>
</div>

<table>
<tr>
  <th>Nama Siswa</th>
  <th>NISN</th>
  <th>Status</th>
  <th>Keterangan</th>
  <th>Tanggal</th>
</tr>

<?php
// Menggunakan $conn yang berasal dari file config.php
$query = mysqli_query($conn, "
  SELECT siswa.nama, siswa.nisn, absensi.status, 
         IFNULL(absensi.keterangan,'-') as keterangan,
         absensi.tanggal
  FROM absensi
  JOIN siswa ON absensi.id_siswa = siswa.id
  WHERE absensi.tanggal='$tgl'
");

if (!$query) {
    die("<tr><td colspan='5'>Error Query: " . mysqli_error($conn) . "</td></tr>");
}

if(mysqli_num_rows($query) == 0){
  echo "<tr><td colspan='5'>Belum ada data pada tanggal ini</td></tr>";
} else {
  while($d = mysqli_fetch_array($query)){
  ?>
  <tr>
    <td><?= htmlspecialchars($d['nama']) ?></td>
    <td><?= htmlspecialchars($d['nisn']) ?></td>
    <td class="<?= htmlspecialchars(strtolower($d['status'])) ?>">
      <?= strtoupper(htmlspecialchars($d['status'])) ?>
    </td>
    <td><?= htmlspecialchars($d['keterangan']) ?></td>
    <td><?= htmlspecialchars($d['tanggal']) ?></td>
  </tr>
  <?php 
  } 
}
?>
</table>