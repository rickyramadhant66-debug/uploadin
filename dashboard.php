<?php
session_start();

// Redirect jika belum login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Redirect jika bukan guru
if ($_SESSION['role'] !== 'guru') {
    header("Location: laporan.php");
    exit;
}

class InfoSekolah {
    public $namaSekolah;
    public $tahunPelajaran;
    public $semester;

    public function __construct($nama, $tp, $semester) {
        $this->namaSekolah = $nama;
        $this->tahunPelajaran = $tp;
        $this->semester = $semester;
    }
}

class Guru {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }
}

// Catatan: Class JadwalMengajar dan $daftarJadwal dihapus karena datanya tidak dirender sama sekali di HTML bawah.

$infoSekolah = new InfoSekolah(
    "SMK NEGERI 1 JAKARTA",
    "TP. 2025-2026",
    "AKHIR SEMESTER GENAP"
);

$guru = new Guru(
    $_SESSION['username'] ?? '-'
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kejar.Prestasi - Dashboard Guru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --primary-color: #4338ca;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 40px; }

        /* ====== NAVBAR ====== */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            background-color: var(--card-bg); padding: 14px 5%;
            border-bottom: 1px solid var(--border-color); position: sticky; top: 0; z-index: 200;
        }
        .brand { display: flex; align-items: center; gap: 8px; font-weight: 700; color: var(--success); font-size: 1.2rem; }
        
        /* Profile Dropdown */
        .user-profile-nav {
            position: relative;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.9rem; font-weight: 600;
            cursor: pointer; user-select: none;
        }
        .avatar-nav {
            width: 32px; height: 32px; border-radius: 50%;
            background-color: var(--warning); color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 0.9rem;
        }
        .chevron-icon {
            font-size: 0.75rem; color: var(--text-muted);
            transition: transform 0.25s ease;
        }
        .user-profile-nav.open .chevron-icon {
            transform: rotate(180deg);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            display: none;
            position: absolute; top: calc(100% + 12px); right: 0;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            min-width: 230px;
            overflow: hidden;
            z-index: 300;
            animation: dropIn 0.2s ease;
        }
        .user-profile-nav.open .dropdown-menu {
            display: block;
        }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            display: flex; align-items: center; gap: 13px;
            padding: 13px 18px;
            font-size: 0.88rem; font-weight: 500; color: var(--text-main);
            text-decoration: none; cursor: pointer;
            transition: background 0.15s;
        }
        .dropdown-item:hover { background-color: #f1f5f9; }
        .dropdown-item i {
            width: 20px; text-align: center;
            color: var(--text-muted); font-size: 1rem;
        }
        .dropdown-item.logout {
            border-top: 1px solid var(--border-color);
            color: #ef4444;
        }
        .dropdown-item.logout i { color: #ef4444; }

        /* ====== CONTAINER ====== */
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* ====== BANNER ====== */
        .banner-card {
            background-color: #eef2ff;
            border-radius: 20px; padding: 36px 20px 28px;
            text-align: center; margin-bottom: 25px;
            display: flex; flex-direction: column; align-items: center;
        }
        .logo-sekolah {
            width: 60px; height: 60px; background-color: #0b4084;
            border-radius: 50%; margin-bottom: 15px;
            display: flex; align-items: center; justify-content: center;
            color: #fffb00; font-size: 1.6rem;
        }
        .judul-sekolah { font-size: 2.2rem; font-weight: 800; color: #1e3a8a; margin-bottom: 8px; }
        .sub-banner {
            font-size: 0.9rem; color: #64748b; font-weight: 500;
            margin-bottom: 18px; text-transform: uppercase; letter-spacing: 0.5px;
        }

        /* ====== Menu Perwalian ====== */
        .menu-row {
            display: flex; align-items: center; gap: 15px;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px 20px; cursor: pointer;
            transition: background-color 0.15s;
        }
        .menu-row:hover { background-color: #f8fafc; }
        .menu-icon {
            width: 35px; height: 35px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
        }
        .icon-absensi { background-color: #fdf2f8; color: #ec4899; }
        .menu-text h4 { font-size: 0.95rem; font-weight: 600; margin-bottom: 2px; }
        .menu-text p { font-size: 0.85rem; color: var(--text-muted); }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Kejar Prestasi</div>

        <div class="user-profile-nav" id="profileToggle">
            <span><?php echo htmlspecialchars($guru->nama); ?></span>
            <div class="avatar-nav"><?php echo htmlspecialchars(mb_substr($guru->nama, 0, 1)); ?></div>
            <i class="fa-solid fa-chevron-down chevron-icon"></i>

            <div class="dropdown-menu">
                <a class="dropdown-item" href="#"><i class="fa-regular fa-circle-user"></i> Ganti Foto Profil</a>
                <a class="dropdown-item" href="#"><i class="fa-solid fa-lock"></i> Ganti Password</a>
                <a class="dropdown-item" href="#"><i class="fa-regular fa-book-open"></i> Panduan Pengguna</a>
                <a class="dropdown-item logout" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="banner-card">
            <div class="logo-sekolah"><i class="fa-solid fa-star"></i></div>
            <div class="judul-sekolah"><?php echo htmlspecialchars($infoSekolah->namaSekolah); ?></div>
            <div class="sub-banner">
                <?php echo htmlspecialchars($infoSekolah->tahunPelajaran); ?> &bull; Selasa, 26 Mei 2026 &bull; <?php echo htmlspecialchars($infoSekolah->semester); ?>
            </div>
        </div>

        <div class="menu-row" onclick="window.location.href='index.php';">
            <div class="menu-icon icon-absensi"><i class="fa-solid fa-user-check"></i></div>
            <div class="menu-text">
                <h4>Absensi Kehadiran Siswa</h4>
                <p>Fitur Absensi Digital Siswa</p>
            </div>
        </div>
    </div>

    <script>
        // ====== Profile Dropdown ======
        const profileToggle = document.getElementById('profileToggle');

        profileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            profileToggle.classList.toggle('open');
        });

        // Klik di luar dropdown → tutup
        document.addEventListener('click', () => {
            profileToggle.classList.remove('open');
        });

        // Jangan tutup kalau klik di dalam dropdown
        profileToggle.querySelector('.dropdown-menu').addEventListener('click', (e) => {
            e.stopPropagation();
        });
    </script>
</body>
</html>