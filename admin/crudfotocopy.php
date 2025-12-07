<?php
// admin/crudfotocopy.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// include koneksi (file harus berada satu level di atas folder admin)
$koneksi_path = __DIR__ . '/../koneksi.php';
if (!file_exists($koneksi_path)) {
    die("File koneksi tidak ditemukan: $koneksi_path");
}
include $koneksi_path;

// cek koneksi object
if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    die("Variabel \$koneksi tidak tersedia. Periksa isi koneksi.php");
}

// cek role admin (sesuaikan session key kalau berbeda)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// helper untuk menampilkan pesan notifikasi
$flash = '';
if (isset($_GET['ok'])) {
    $flash = htmlspecialchars($_GET['ok']);
}

// ======================
// HANDLE CREATE (POST add)
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nama_toko = trim($_POST['nama_toko'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $latitude = trim($_POST['latitude'] ?? '');
    $longitude = trim($_POST['longitude'] ?? '');
    $jam_buka = trim($_POST['jam_buka'] ?? '');
    $jam_tutup = trim($_POST['jam_tutup'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // validasi sederhana
    $errors = [];
    if ($nama_toko === '') $errors[] = 'Nama toko wajib diisi';
    if ($alamat === '') $errors[] = 'Alamat wajib diisi';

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
                mysqli_stmt_close($stmt);
                header("Location: admin/crudfotocopy.php?ok=created");
                exit();
            } else {
                $errors[] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $errors[] = "Prepare failed: " . mysqli_error($koneksi);
        }
    }
}

// ======================
// HANDLE UPDATE (POST update)
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nama_toko = trim($_POST['nama_toko'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $latitude = trim($_POST['latitude'] ?? '');
    $longitude = trim($_POST['longitude'] ?? '');
    $jam_buka = trim($_POST['jam_buka'] ?? '');
    $jam_tutup = trim($_POST['jam_tutup'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $errors = [];
    if ($id <= 0) $errors[] = 'ID tidak valid';
    if ($nama_toko === '') $errors[] = 'Nama toko wajib diisi';
    if ($alamat === '') $errors[] = 'Alamat wajib diisi';

    if (empty($errors)) {
        $sql = "UPDATE fotocopy_locations SET nama_toko = ?, alamat = ?, latitude = ?, longitude = ?, jam_buka = ?, jam_tutup = ?, phone = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssddsssi",
                $nama_toko, $alamat, $latitude, $longitude, $jam_buka, $jam_tutup, $phone, $id
            );
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_errno($stmt) === 0) {
                mysqli_stmt_close($stmt);
                header("Location: crudfotocopy.php?ok=updated");
                exit();
            } else {
                $errors[] = "Gagal update: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $errors[] = "Prepare failed: " . mysqli_error($koneksi);
        }
    }
}

// ======================
// HANDLE DELETE (GET delete)
// ======================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $sql = "DELETE FROM fotocopy_locations WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: admin/crudfotocopy.php?ok=deleted");
            exit();
        } else {
            $errors[] = "Gagal hapus: " . mysqli_error($koneksi);
        }
    } else {
        $errors[] = "ID tidak valid untuk dihapus";
    }
}

// Ambil semua data untuk ditampilkan
$q = "SELECT * FROM fotocopy_locations ORDER BY id DESC";
$result = mysqli_query($koneksi, $q);
$sql_error = false;
if (!$result) {
    $sql_error = mysqli_error($koneksi);
}

// kecilkan resiko XSS saat menampilkan
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES); }

?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - CRUD Fotocopy</title>
<<style>
:root {
    --cyan: #00b7ff;
    --magenta: #ff00a8;
    --yellow: #ffe600;
    --black: #111;
    --card-bg: #ffffff;
    --bg: #fafafa;
}

*{box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
    margin:0;
    background: var(--bg);
    animation: gradientMove 12s ease infinite;
    background: linear-gradient(135deg, #fff 0%, #ffeafc 50%, #e6fbff 100%);
    overflow-x:hidden;
}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;
    top:0;left:0;bottom:0;
    width:240px;
    padding:25px 20px;
    background:#000;
    color:#fff;
    border-right:4px solid var(--magenta);
    box-shadow:6px 0 15px rgba(0,0,0,0.2);
    animation: slideLeft 0.8s ease;
}

.sidebar h2{
    font-size:22px;
    margin-bottom:20px;
    text-align:center;
    color:var(--yellow);
    text-shadow:0 0 10px var(--magenta);
}

.sidebar a{
    display:block;
    padding:12px 14px;
    text-decoration:none;
    background:#111;
    color:#fff;
    border-left:4px solid transparent;
    margin-bottom:10px;
    border-radius:10px;
    transition:0.25s;
    font-weight:600;
}
.sidebar a:hover{
    border-left:4px solid var(--cyan);
    background:#1a1a1a;
    transform:translateX(6px) scale(1.03);
    box-shadow:0 0 12px var(--cyan);
}

.logout{
    background:var(--magenta);
    bottom:20px;
    position:absolute;
    left:20px;right:20px;
    text-align:center;
    padding:10px;
    border-radius:10px;
    color:#fff;
    font-weight:600;
    transition:.25s;
}
.logout:hover{
    transform:scale(1.05);
    box-shadow:0 0 12px var(--magenta);
}

/* ===== MAIN ===== */
.main{
    margin-left:260px;
    padding:35px;
    animation: fadeIn 0.8s ease;
}

.card{
    background:var(--card-bg);
    padding:25px;
    border-radius:18px;
    box-shadow:0 8px 15px rgba(0,0,0,0.1);
    border:3px dashed var(--cyan);
    transition:0.35s;
}
.card:hover{
    transform:scale(1.01);
    box-shadow:0 0 15px var(--cyan);
}

/* ===== BUTTON ===== */
.btn{
    padding:9px 15px;
    border-radius:10px;
    border:0;
    cursor:pointer;
    font-weight:600;
    transition:0.25s;
}

.btn.primary{
    background:var(--magenta);
    color:#fff;
    box-shadow:0 0 12px var(--magenta);
}
.btn.primary:hover{
    background:#ff33c9;
    transform:scale(1.06);
}

.btn.ghost{
    border:2px solid var(--cyan);
    color:var(--cyan);
}
.btn.ghost:hover{
    background:var(--cyan);
    color:#fff;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:var(--black);
    color:#fff;
    padding:12px;
    border-bottom:3px solid var(--yellow);
    text-transform:uppercase;
}

td{
    padding:10px;
    border-bottom:1px solid #eee;
}

.actions button{
    background:var(--yellow);
    border-radius:8px;
}

.actions button:hover{
    transform:scale(1.08);
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    backdrop-filter:blur(5px);
    align-items:center;
    justify-content:center;
    animation: fadeIn 0.3s;
}

.modal .box{
    background:#fff;
    width:100%;
    max-width:700px;
    padding:25px;
    border-radius:15px;
    animation: popUp 0.4s ease;
    border:4px solid var(--magenta);
}

.field label{
    color:var(--magenta);
    font-weight:600;
}

.field input, .field textarea{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:2px solid var(--cyan);
    outline:none;
    transition:.25s;
}
.field input:focus, .field textarea:focus{
    border-color:var(--magenta);
    box-shadow:0 0 10px var(--magenta);
}

/* ===== ANIMASI ===== */

@keyframes slideLeft{
    from{opacity:0; transform:translateX(-40px);}
    to{opacity:1; transform:translateX(0);}
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes popUp{
    from{transform:scale(0.7); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* ===== BUBBLE HARJUKU BG ===== */
body::before {
    content:"";
    position:fixed;
    top:-50px; left:-50px;
    width:300px; height:300px;
    background:var(--cyan);
    border-radius:50%;
    filter:blur(70px);
    opacity:.4;
    animation: float1 9s infinite alternate;
}

body::after {
    content:"";
    position:fixed;
    bottom:-60px; right:-60px;
    width:300px; height:300px;
    background:var(--magenta);
    border-radius:50%;
    filter:blur(70px);
    opacity:.4;
    animation: float2 8s infinite alternate;
}

@keyframes float1{
    from{transform:translateY(0);}
    to{transform:translateY(60px);}
}
@keyframes float2{
    from{transform:translateY(0);}
    to{transform:translateY(-60px);}
}

</style>

</head>
<body>

<nav class="sidebar" aria-label="Sidebar">
    <h2>Panel Admin</h2>
    <a href="crudfotocopy.php"><i class="fa fa-copy"></i>&nbsp; Data Fotocopy</a>
    <a href="admindash.php"><i class="fa fa-house"></i>&nbsp; Dashboard</a>
    <a class="logout" href="logout.php"><i class="fa fa-right-from-bracket"></i>&nbsp; Keluar</a>
</nav>

<main class="main">
    <div class="card" role="region" aria-labelledby="pageTitle">
        <h1 id="pageTitle">Daftar Lokasi Fotocopy</h1>
        <p class="muted">Kelola lokasi fotocopy — tambah, edit, atau hapus data.</p>

        <div class="toolbar">
            <button class="btn primary" onclick="openModal('modalAdd')"><i class="fa fa-plus"></i>&nbsp; Tambah Lokasi</button>
            <div style="margin-left:auto">
                <span class="badge">Total: 
                <?php
                    if ($sql_error) {
                        echo '0';
                    } else {
                        $cntR = mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM fotocopy_locations");
                        $cnt = ($cntR ? mysqli_fetch_assoc($cntR)['c'] : 0);
                        echo (int)$cnt;
                    }
                ?>
                </span>
            </div>
        </div>

        <?php if (!empty($flash)): ?>
            <div style="padding:10px;background:#e6ffed;border-radius:8px;margin-bottom:12px;color:#064e2f">
                <?= e($flash) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors ?? [])): ?>
            <div style="padding:10px;background:#fff4f4;border-radius:8px;margin-bottom:12px;color:#7a1d1d">
                <strong>Kesalahan:</strong>
                <ul>
                    <?php foreach ($errors as $er): ?>
                        <li><?= e($er) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div style="overflow:auto">
            <table role="table" aria-label="Daftar lokasi">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Nama Toko</th>
                        <th style="min-width:260px">Alamat</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th style="width:170px">Jam Buka - Tutup</th>
                        <th style="width:140px">Phone</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($sql_error) {
                    echo "<tr><td colspan='8' style='color:#c00;padding:12px'>KESALAHAN QUERY: ".e($sql_error)."</td></tr>";
                } else {
                    if (mysqli_num_rows($result) === 0) {
                        echo "<tr><td colspan='8' style='padding:12px;text-align:center'>Belum ada data.</td></tr>";
                    } else {
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = (int)$row['id'];
                            $nama_t = e($row['nama_toko']);
                            $alamat_t = e($row['alamat']);
                            $lat = e($row['latitude']);
                            $lng = e($row['longitude']);
                            $jb = e($row['jam_buka']);
                            $jt = e($row['jam_tutup']);
                            $phone = e($row['phone']);

                            // json encode values for safe JS injection
                            $jsNama = json_encode($row['nama_toko']);
                            $jsAlamat = json_encode($row['alamat']);
                            $jsLat = json_encode($row['latitude']);
                            $jsLng = json_encode($row['longitude']);
                            $jsJb = json_encode($row['jam_buka']);
                            $jsJt = json_encode($row['jam_tutup']);
                            $jsPhone = json_encode($row['phone']);

                            echo "<tr>
                                    <td>{$i}</td>
                                    <td>{$nama_t}</td>
                                    <td>{$alamat_t}</td>
                                    <td>{$lat}</td>
                                    <td>{$lng}</td>
                                    <td>{$jb} - {$jt}</td>
                                    <td>{$phone}</td>
                                    <td class='actions'>
                                        <button class='btn' onclick='openEdit($id, $jsNama, $jsAlamat, $jsLat, $jsLng, $jsJb, $jsJt, $jsPhone)'>Edit</button>
                                        <form method='GET' style='display:inline' onsubmit=\"return confirm('Yakin ingin menghapus?')\">
                                            <input type='hidden' name='delete' value='{$id}'>
                                           <button type='submit' 
        class='btn' 
        style='background:#ff4e4e;color:#fff;border-radius:8px;box-shadow:0 0 8px #ff4e4e'
        >
    Hapus
</button>

                                    </td>
                                  </tr>";
                            $i++;
                        }
                    }
                }
                ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<!-- MODAL ADD -->
<div class="modal" id="modalAdd" aria-hidden="true">
    <div class="box" role="dialog" aria-modal="true" aria-labelledby="addTitle">
        <h3 id="addTitle">Tambah Lokasi Fotocopy</h3>
        <form method="POST" onsubmit="return validateAdd(this)">
            <input type="hidden" name="action" value="add">
            <div class="field"><label>Nama Toko</label><input name="nama_toko" required></div>
            <div class="field"><label>Alamat</label><textarea name="alamat" rows="3" required></textarea></div>
            <div class="form-row">
                <div class="col field"><label>Latitude</label><input name="latitude" required></div>
                <div class="col field"><label>Longitude</label><input name="longitude" required></div>
            </div>
            <div class="form-row">
                <div class="col field"><label>Jam Buka</label><input name="jam_buka" placeholder="08:00"></div>
                <div class="col field"><label>Jam Tutup</label><input name="jam_tutup" placeholder="17:00"></div>
            </div>
            <div class="field"><label>Phone</label><input name="phone" placeholder="0812..." ></div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <button type="button" class="btn ghost" onclick="closeModal('modalAdd')">Batal</button>
                <button type="submit" class="btn primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal" id="modalEdit" aria-hidden="true">
    <div class="box" role="dialog" aria-modal="true" aria-labelledby="editTitle">
        <h3 id="editTitle">Edit Lokasi</h3>
        <form method="POST" onsubmit="return validateEdit(this)">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <div class="field"><label>Nama Toko</label><input name="nama_toko" id="edit_nama" required></div>
            <div class="field"><label>Alamat</label><textarea name="alamat" id="edit_alamat" rows="3" required></textarea></div>
            <div class="form-row">
                <div class="col field"><label>Latitude</label><input name="latitude" id="edit_lat" required></div>
                <div class="col field"><label>Longitude</label><input name="longitude" id="edit_lng" required></div>
            </div>
            <div class="form-row">
                <div class="col field"><label>Jam Buka</label><input name="jam_buka" id="edit_jb"></div>
                <div class="col field"><label>Jam Tutup</label><input name="jam_tutup" id="edit_jt"></div>
            </div>
            <div class="field"><label>Phone</label><input name="phone" id="edit_phone"></div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <button type="button" class="btn ghost" onclick="closeModal('modalEdit')">Batal</button>
                <button type="submit" class="btn primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id){ document.getElementById(id).style.display='flex'; document.getElementById(id).removeAttribute('aria-hidden'); }
function closeModal(id){ document.getElementById(id).style.display='none'; document.getElementById(id).setAttribute('aria-hidden','true'); }

function openEdit(id, nama, alamat, lat, lng, jb, jt, phone) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_lat').value = lat;
    document.getElementById('edit_lng').value = lng;
    document.getElementById('edit_jb').value = jb;
    document.getElementById('edit_jt').value = jt;
    document.getElementById('edit_phone').value = phone;
    openModal('modalEdit');
}

function validateAdd(form) {
    if (!form.nama_toko.value.trim() || !form.alamat.value.trim()) {
        alert('Nama dan alamat wajib diisi');
        return false;
    }
    return true;
}
function validateEdit(form) {
    if (!form.nama_toko.value.trim() || !form.alamat.value.trim()) {
        alert('Nama dan alamat wajib diisi');
        return false;
    }
    return true;
}
</script>

</body>
</html>
