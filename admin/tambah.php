<?php
// admin/tambah_fotocopy.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// include koneksi
$koneksi_path = __DIR__ . '/../koneksi.php';
if (!file_exists($koneksi_path)) {
    die("File koneksi tidak ditemukan.");
}
include $koneksi_path;

// cek role admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$errors = [];
$success = "";

// HANDLE SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_toko  = trim($_POST['nama_toko']);
    $alamat     = trim($_POST['alamat']);
    $latitude   = trim($_POST['latitude']);
    $longitude  = trim($_POST['longitude']);
    $jam_buka   = trim($_POST['jam_buka']);
    $jam_tutup  = trim($_POST['jam_tutup']);
    $phone      = trim($_POST['phone']);

    if ($nama_toko === "") $errors[] = "Nama toko wajib diisi";
    if ($alamat === "") $errors[] = "Alamat wajib diisi";

    if (empty($errors)) {
        $sql = "INSERT INTO fotocopy_locations (nama_toko, alamat, latitude, longitude, jam_buka, jam_tutup, phone)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssddsss", 
                $nama_toko, $alamat, $latitude, $longitude, $jam_buka, $jam_tutup, $phone
            );
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_errno($stmt) === 0) {
                $success = "Data berhasil ditambahkan!";
            } else {
                $errors[] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Prepare error: " . mysqli_error($koneksi);
        }
    }
}

// function anti xss
function e($s){ return htmlspecialchars($s ?? "", ENT_QUOTES); }

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Fotocopy</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    :root{--bg:#f6f9fc;--card:#fff;--primary:#2563eb;--danger:#dc2626;--muted:#6b7280}
    body{margin:0;font-family:Inter;background:var(--bg);color:#111}

    /* SIDEBAR */
    .sidebar{
        position:fixed;top:0;left:0;bottom:0;
        width:220px;background:#0f172a;color:#fff;padding:20px
    }
    .sidebar a{
        display:block;color:#e6eef8;padding:10px;border-radius:6px;
        text-decoration:none;margin-bottom:6px
    }
    .sidebar a:hover{background:rgba(255,255,255,0.05)}
    .logout{background:#dc2626;text-align:center}

    /* MAIN */
    .main{margin-left:250px;padding:25px}
    .card{
        background:var(--card);padding:20px;border-radius:10px;
        box-shadow:0 6px 18px rgba(0,0,0,0.06);max-width:700px
    }
    .field{margin-bottom:12px}
    .field label{color:var(--muted);margin-bottom:4px;display:block}
    .field input,.field textarea{
        width:100%;padding:10px;border:1px solid #d9e1ec;border-radius:8px
    }
    .btn{
        padding:10px 14px;border-radius:8px;border:0;cursor:pointer
    }
    .primary{background:var(--primary);color:#fff}
    .ghost{background:#fff;border:1px solid #d9e1ec}

</style>
</head>

<body>

<!-- SIDEBAR -->
<nav class="sidebar">
    <h2 style="text-align:center;margin-top:0">Panel Admin</h2>

    <a href="crudfotocopy.php"><i class="fa fa-copy"></i> Data Fotocopy</a>
    <a href="../admindash.php"><i class="fa fa-house"></i> Dashboard</a>

    <a class="logout" href="../logout.php"><i class="fa fa-right-from-bracket"></i> Keluar</a>
</nav>

<!-- MAIN -->
<main class="main">
    <div class="card">

        <h2>Tambah Lokasi Fotocopy</h2>
        <p class="muted">Masukkan data fotocopy baru</p>

        <?php if ($success): ?>
            <div style="padding:10px;background:#e8ffe8;border-radius:6px;color:#145c2e;margin-bottom:10px">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="padding:10px;background:#ffecec;border-radius:6px;color:#8b1a1a;margin-bottom:10px">
                <strong>Kesalahan:</strong>
                <ul>
                <?php foreach($errors as $er): ?>
                    <li><?= e($er) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="field">
                <label>Nama Toko</label>
                <input name="nama_toko" required>
            </div>

            <div class="field">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" required></textarea>
            </div>

            <div class="field">
                <label>Latitude</label>
                <input name="latitude" required>
            </div>

            <div class="field">
                <label>Longitude</label>
                <input name="longitude" required>
            </div>

            <div class="field">
                <label>Jam Buka</label>
                <input name="jam_buka" placeholder="08:00">
            </div>

            <div class="field">
                <label>Jam Tutup</label>
                <input name="jam_tutup" placeholder="17:00">
            </div>

            <div class="field">
                <label>No. Telepon</label>
                <input name="phone" placeholder="0812...">
            </div>

            <div style="margin-top:20px;display:flex;gap:10px">
                <a href="crudfotocopy.php" class="btn ghost">Kembali</a>
                <button type="submit" class="btn primary">Simpan</button>
            </div>

        </form>

    </div>
</main>

</body>
</html>
