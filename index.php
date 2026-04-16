<?php
// ========== KONEKSI DATABASE ==========
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_pengaduan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ========== SESSION START ==========
session_start();

// ========== CEK LOGIN ==========
// Jika belum login, tampilkan halaman login
if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    
    // Proses Login
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $level = $_POST['level'];
        
        if ($level == 'admin') {
            $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
            if (mysqli_num_rows($query) > 0) {
                $_SESSION['admin'] = $username;
                $_SESSION['user_level'] = 'admin';
                header("location: index.php");
                exit();
            }
        } else {
            $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$username' AND password='$password'");
            if (mysqli_num_rows($query) > 0) {
                $data = mysqli_fetch_array($query);
                $_SESSION['siswa'] = $username;
                $_SESSION['nama_siswa'] = $data['nama'];
                $_SESSION['user_level'] = 'siswa';
                header("location: index.php");
                exit();
            }
        }
        $error = "Login gagal! Username/Password salah!";
    }
    
    // Tampilkan Halaman Login
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Sistem Pengaduan Sekolah</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #384146 0%, #384146 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .login-container {
                max-width: 400px;
                width: 100%;
                background: white;
                padding: 40px;
                border-radius: 16px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                animation: fadeIn 0.5s ease;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            h2 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
            input, select {
                width: 100%;
                padding: 12px 16px;
                margin-bottom: 15px;
                border: 2px solid #e0e0e0;
                border-radius: 10px;
                font-size: 15px;
            }
            input:focus, select:focus { outline: none; border-color: #3498db; }
            button {
                width: 100%;
                background: linear-gradient(135deg, #3498db, #2980b9);
                color: white;
                padding: 12px;
                border: none;
                border-radius: 10px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
            }
            button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(52,152,219,0.4); }
            .alert-error {
                background: #f8d7da;
                color: #721c24;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #dc3545;
            }
            .demo-info {
                margin-top: 20px;
                padding: 12px;
                background: #e8f4fd;
                border-radius: 8px;
                font-size: 12px;
                color: #2c3e50;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>🔐 Login Sistem Pengaduan</h2>
            <?php if(isset($error)) echo "<div class='alert-error'>❌ $error</div>"; ?>
            <form method="post">
                <input type="text" name="username" placeholder="Username / NIS" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="level" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="admin">👨‍💼 Admin</option>
                    <option value="siswa">👨‍🎓 Siswa</option>
                </select>
                <button type="submit" name="login">Login</button>
            </form>
            <div class="demo-info">
                <strong>📋 Demo Akun:</strong><br>
                Admin: username = admin | password = admin<br>
                Siswa: NIS = 12345 | password = 123
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// ========== FUNGSI LOGOUT ==========
if (isset($_GET['logout'])) {
    session_destroy();
    header("location: index.php");
    exit();
}

// ========== FUNGSI CRUD ==========

// CREATE - Tambah Aspirasi (untuk siswa DAN admin)
if (isset($_POST['simpan_aspirasi']) && (isset($_SESSION['siswa']) || isset($_SESSION['admin']))) {
    // Jika admin yang menambah, bisa pilih NIS
    if (isset($_SESSION['admin']) && !empty($_POST['nis_custom'])) {
        $nis = mysqli_real_escape_string($conn, $_POST['nis_custom']);
    } else {
        $nis = $_SESSION['siswa'] ?? '12345';
    }
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    
    $query = "INSERT INTO aspirasi (nis, id_kategori, lokasi, keterangan, status, tanggal) 
              VALUES ('$nis', '$kategori', '$lokasi', '$keterangan', 'Menunggu', CURDATE())";
    
    if (mysqli_query($conn, $query)) {
        $success = "Pengaduan berhasil dikirim!";
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal: " . mysqli_error($conn);
    }
}

// UPDATE - Edit Status & Feedback (hanya untuk admin)
if (isset($_POST['update_aspirasi']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_aspirasi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    
    $query = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Data berhasil diupdate!";
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}

// PROSES - Update status ke "Diproses" (untuk admin)
if (isset($_GET['proses']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['proses']);
    $query = "UPDATE aspirasi SET status='Diproses' WHERE id_aspirasi='$id'";
    if (mysqli_query($conn, $query)) {
        $success = "Status berhasil diubah menjadi DIPROSES!";
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}

// SELESAI - Update status ke "Selesai" (untuk admin)
if (isset($_GET['selesai']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['selesai']);
    $query = "UPDATE aspirasi SET status='Selesai' WHERE id_aspirasi='$id'";
    if (mysqli_query($conn, $query)) {
        $success = "Status berhasil diubah menjadi SELESAI!";
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}

// DELETE - Hapus Aspirasi (hanya untuk admin)
if (isset($_GET['hapus']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM aspirasi WHERE id_aspirasi='$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Data berhasil dihapus!";
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal hapus: " . mysqli_error($conn);
    }
}

// Ambil data untuk EDIT (hanya untuk admin)
$edit_data = null;
if (isset($_GET['edit']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}

// Ambil semua data aspirasi untuk ditampilkan
$query = "SELECT aspirasi.*, kategori.nama_kategori, siswa.nama 
          FROM aspirasi 
          JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
          JOIN siswa ON aspirasi.nis = siswa.nis
          ORDER BY aspirasi.tanggal DESC";
$data = mysqli_query($conn, $query);

// Statistik
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi"));
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Diproses'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Selesai'"));

// Pesan sukses dari URL
if (isset($_GET['success'])) {
    $success = "Operasi berhasil dilakukan!";
}

// Ambil daftar siswa untuk dropdown admin
$daftar_siswa = mysqli_query($conn, "SELECT nis, nama FROM siswa ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Sekolah</title>
    <style>
        /* ========== CSS LENGKAP DENGAN WARNA BIRU MUDA ========== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #384146 0%, #384146E0 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 20px auto;
            background: #F0F8FF;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 { color: #1a6b8a; margin-bottom: 10px; }
        h2 { color: #1a6b8a; border-left: 5px solid #4fc3f7; padding-left: 15px; margin: 25px 0 20px 0; }
        h3 { color: #1a6b8a; margin-bottom: 15px; }
        nav {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        .nav-links { display: flex; gap: 20px; flex-wrap: wrap; }
        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            transition: 0.3s;
            cursor: pointer;
        }
        nav a:hover { background: rgba(255,255,255,0.2); transform: translateY(-2px); }
        .user-info { color: white; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px; }
        .refresh-btn {
            background: rgba(255,255,255,0.3);
            padding: 8px 16px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .refresh-btn:hover { background: rgba(255,255,255,0.5); transform: rotate(180deg); }
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #b3e5fc;
        }
        .form-row { display: flex; flex-direction: column; gap: 8px; }
        label { font-weight: 600; color: #0288d1; }
        input, select, textarea {
            padding: 12px 16px;
            border: 2px solid #b3e5fc;
            border-radius: 10px;
            font-size: 15px;
            width: 100%;
            transition: 0.3s;
            background: white;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #0288d1;
            box-shadow: 0 0 0 3px rgba(2,136,209,0.1);
        }
        textarea { height: 100px; resize: vertical; }
        button, .btn {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }
        button:hover, .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(2,136,209,0.4); }
        .btn-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .btn-success { background: linear-gradient(135deg, #27ae60, #1e8449); }
        .btn-warning { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .btn-info { background: linear-gradient(135deg, #0288d1, #4fc3f7); }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            background: white;
        }
        th {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
            color: white;
            padding: 14px;
            text-align: left;
        }
        td { padding: 12px; border-bottom: 1px solid #b3e5fc; vertical-align: middle; }
        tr:hover { background-color: #e1f5fe; }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            color: white;
            display: inline-block;
            text-transform: uppercase;
        }
        .bg-menunggu { background: #e67e22; }
        .bg-diproses { background: #0288d1; }
        .bg-selesai { background: #27ae60; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            padding: 25px;
            border-radius: 12px;
            color: white;
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { font-size: 14px; text-transform: uppercase; color: white; margin: 0; }
        .stat-card p { font-size: 32px; font-weight: bold; margin-top: 10px; }
        .bg-total { background: linear-gradient(135deg, #0288d1, #4fc3f7); }
        .bg-menunggu-card { background: linear-gradient(135deg, #e67e22, #d35400); }
        .bg-diproses-card { background: linear-gradient(135deg, #0288d1, #4fc3f7); }
        .bg-selesai-card { background: linear-gradient(135deg, #27ae60, #1e8449); }
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
            animation: slideIn 0.3s ease;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #dc3545;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-small { padding: 5px 12px; font-size: 12px; border-radius: 5px; }
        .feedback-box {
            background: #e1f5fe;
            padding: 8px 12px;
            border-radius: 8px;
            font-style: italic;
            color: #0277bd;
            font-size: 12px;
            max-width: 200px;
        }
        .keterangan-rusak {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #e65100;
        }
        @media (max-width: 768px) {
            .container { padding: 20px; }
            table { display: block; overflow-x: auto; }
            .stats-grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
            nav { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- NAVIGASI -->
        <nav>
            <div class="nav-links">
                <a href="#" onclick="showSection('dashboard')">📊 Dashboard</a>
                <a href="#" onclick="showSection('create')">📝 Kirim Pengaduan</a>
                <a href="#" onclick="showSection('read')">📋 Data Aspirasi</a>
                <div class="refresh-btn" onclick="refreshPage()">🔄 Refresh</div>
            </div>
            <div class="user-info">
                👋 <?= isset($_SESSION['admin']) ? 'Admin: ' . $_SESSION['admin'] : (isset($_SESSION['siswa']) ? 'Siswa: ' . ($_SESSION['nama_siswa'] ?? $_SESSION['siswa']) : '') ?>
                | <a href="?logout=1" style="color: white; text-decoration: none;">🚪 Logout</a>
            </div>
        </nav>

        <!-- NOTIFIKASI -->
        <?php if(isset($success)): ?>
            <div class="alert-success">✅ <?= $success ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert-error">❌ <?= $error ?></div>
        <?php endif; ?>

        <!-- SECTION DASHBOARD -->
        <div id="dashboardSection">
            <h1>📊 Dashboard <?= isset($_SESSION['admin']) ? 'Admin' : 'Siswa' ?></h1>
            <p>Selamat datang di Sistem Pengaduan Sarana Sekolah</p>
            
            <div class="stats-grid">
                <div class="stat-card bg-total">
                    <h3>Selesai
                    <p><?= $total ?></p>
                </div>
                <div class="stat-card bg-menunggu-card">
                    <h3>Menunggu</h3>
                    <p><?= $menunggu ?></p>
                </div>
                <div class="stat-card bg-diproses-card">
                    <h3>Diproses</h3>
                    <p><?= $diproses ?></p>
                </div>
                <div class="stat-card bg-selesai-card">
                    <h3>Total Aspirasi</h3>
                    <p><?= $selesai ?></p>
                </div>
            </div>
        </div>

        <!-- SECTION CREATE (TAMBAH DATA) - UNTUK SISWA DAN ADMIN -->
        <div id="createSection" style="display: none;">
            <h2>📝 Form Kirim Pengaduan</h2>
            <form method="post">
                <?php if(isset($_SESSION['admin'])): ?>
                <div class="form-row">
                    <label>Pilih Siswa (NIS)</label>
                    <select name="nis_custom" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php while($sis = mysqli_fetch_array($daftar_siswa)): ?>
                        <option value="<?= $sis['nis'] ?>"><?= $sis['nis'] ?> - <?= $sis['nama'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="form-row">
                    <label>Kategori Pengaduan</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_array($kategori)):
                        ?>
                        <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Ruang Kelas X RPL, Lantai 2" required>
                </div>
                <div class="form-row">
                    <label>Keterangan / Detail Masalah (Yang Rusak)</label>
                    <textarea name="keterangan" placeholder="Jelaskan detail kerusakan yang ditemukan..." required></textarea>
                </div>
                <button type="submit" name="simpan_aspirasi">📤 Kirim Pengaduan</button>
            </form>
        </div>

        <!-- SECTION READ & CRUD (TAMPIL DATA + EDIT + DELETE) -->
        <div id="readSection" style="display: none;">
            <h2>📋 Daftar Aspirasi Siswa</h2>
            <p>Gunakan tombol aksi untuk mengelola data.</p>
            
            <!-- FORM EDIT (muncul jika ada edit dan admin) -->
            <?php if($edit_data && isset($_SESSION['admin'])): ?>
            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                <h3>✏️ Edit Aspirasi</h3>
                <form method="post">
                    <input type="hidden" name="id_aspirasi" value="<?= $edit_data['id_aspirasi'] ?>">
                    <div class="form-row">
                        <label>Status</label>
                        <select name="status">
                            <option value="Menunggu" <?= $edit_data['status']=='Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Diproses" <?= $edit_data['status']=='Diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="Selesai" <?= $edit_data['status']=='Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Feedback</label>
                        <textarea name="feedback" placeholder="Tulis feedback untuk siswa..."><?= htmlspecialchars($edit_data['feedback']) ?></textarea>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="update_aspirasi" class="btn-success">💾 Simpan Perubahan</button>
                        <a href="?page=read" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            
            <!-- TABEL DATA -->
            <div style="overflow-x: auto;">
                <table border="0" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan (Yang Rusak)</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <?php if(isset($_SESSION['admin'])): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): ?>
                            <?php while($d = mysqli_fetch_array($data)): ?>
                                <?php 
                                // Jika siswa, hanya tampilkan data miliknya sendiri
                                if(isset($_SESSION['siswa']) && $d['nis'] != $_SESSION['siswa']) {
                                    continue;
                                }
                                ?>
                            <tr>
                                <td><?= $d['id_aspirasi'] ?></td>
                                <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($d['nis']) ?></td>
                                <td><?= htmlspecialchars($d['nama']) ?></td>
                                <td><?= htmlspecialchars($d['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($d['lokasi']) ?></td>
                                <td class="keterangan-rusak"><?= htmlspecialchars($d['keterangan']) ?></td>
                                <td>
                                    <span class="badge bg-<?= strtolower($d['status']) ?>">
                                        <?= $d['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?= !empty($d['feedback']) ? '<div class="feedback-box">' . htmlspecialchars($d['feedback']) . '</div>' : '-' ?>
                                </td>
                                <?php if(isset($_SESSION['admin'])): ?>
                                <td class="action-buttons">
                                    <?php if($d['status'] == 'Menunggu'): ?>
                                        <a href="?proses=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small btn-info" style="color: white; text-decoration: none; background: #0288d1; padding: 5px 10px; border-radius: 5px; display: inline-block;" onclick="return confirm('Ubah status menjadi DIPROSES?')">🔄 Proses</a>
                                    <?php endif; ?>
                                    <?php if($d['status'] == 'Diproses'): ?>
                                        <a href="?selesai=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small btn-success" style="color: white; text-decoration: none; background: #27ae60; padding: 5px 10px; border-radius: 5px; display: inline-block;" onclick="return confirm('Ubah status menjadi SELESAI?')">✅ Selesai</a>
                                    <?php endif; ?>
                                    <a href="?edit=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small btn-warning" style="color: white; text-decoration: none; background: #f39c12; padding: 5px 10px; border-radius: 5px; display: inline-block;">✏️ Edit</a>
                                    <a href="?hapus=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small btn-danger" style="color: white; text-decoration: none; background: #e74c3c; padding: 5px 10px; border-radius: 5px; display: inline-block;" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= isset($_SESSION['admin']) ? '10' : '9' ?>" style="text-align: center;">Belum ada data aspirasi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // ========== JAVASCRIPT UNTUK NAVIGASI ==========
        function showSection(section) {
            var dashboard = document.getElementById('dashboardSection');
            var create = document.getElementById('createSection');
            var read = document.getElementById('readSection');
            
            if(dashboard) dashboard.style.display = 'none';
            if(create) create.style.display = 'none';
            if(read) read.style.display = 'none';
            
            if (section === 'dashboard' && dashboard) {
                dashboard.style.display = 'block';
            } else if (section === 'create' && create) {
                create.style.display = 'block';
            } else if (section === 'read' && read) {
                read.style.display = 'block';
            }
            
            // Update URL tanpa reload berlebihan
            if (window.location.search.indexOf('page=' + section) === -1) {
                const url = new URL(window.location);
                url.searchParams.set('page', section);
                window.history.pushState({}, '', url);
            }
        }
        
        // Fungsi Refresh Halaman
        function refreshPage() {
            location.reload();
        }
        
        // Cek parameter URL saat load
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const page = urlParams.get('page');
            if (page === 'create') {
                showSection('create');
            } else if (page === 'read') {
                showSection('read');
            } else {
                showSection('dashboard');
            }
        }
        
        // Auto hide alert setelah 3 detik
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-success, .alert-error');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    if(alert && alert.remove) alert.remove();
                }, 300);
            });
        }, 3000);
    </script>
</body>
</html>