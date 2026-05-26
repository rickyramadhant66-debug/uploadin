<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: login.php");
    exit;
}

class Absensi {

    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function simpan($dataStatus, $dataKet){

        $tgl = date("Y-m-d");

        foreach($dataStatus as $id_siswa => $status){

            $ket = $dataKet[$id_siswa] ?? '';

            $stmt_cek = $this->db->prepare("SELECT id_siswa FROM absensi WHERE id_siswa = ? AND tanggal = ?");
            $stmt_cek->bind_param("is", $id_siswa, $tgl);
            $stmt_cek->execute();
            $cek = $stmt_cek->get_result();

            if($cek->num_rows > 0){
                $stmt_update = $this->db->prepare("UPDATE absensi SET status = ?, keterangan = ? WHERE id_siswa = ? AND tanggal = ?");
                $stmt_update->bind_param("ssis", $status, $ket, $id_siswa, $tgl);
                $stmt_update->execute();
                $stmt_update->close();
            } else {
                $stmt_insert = $this->db->prepare("INSERT INTO absensi (id_siswa, status, keterangan, tanggal) VALUES (?, ?, ?, ?)");
                $stmt_insert->bind_param("isss", $id_siswa, $status, $ket, $tgl);
                $stmt_insert->execute();
                $stmt_insert->close();
            }
            $stmt_cek->close();
        }
    }
}

if(isset($_POST['status'])){
    $absensi = new Absensi($conn);
    $absensi->simpan($_POST['status'], $_POST['ket']);
    header("Location: index.php?save=success");
    exit;
}

header("Location: index.php");
exit;
?>