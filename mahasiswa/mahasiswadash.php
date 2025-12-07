<?php
session_start();
include '../koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Cek role
if ($_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php?err=forbidden");
    exit();
}

$userID = $_SESSION['user_id'];

// Ambil data user
$queryUser = "SELECT * FROM users WHERE id='$userID' LIMIT 1";
$resultUser = mysqli_query($koneksi, $queryUser);

if (!$resultUser) {
    die("QUERY ERROR (USER): " . mysqli_error($koneksi));
}

$user = mysqli_fetch_assoc($resultUser);

if (!$user) {
    die("USER NOT FOUND");
}

$nama  = $user['nama'];
$email = $user['email'];
$role  = $user['role'];

// =========================
// AMBIL DATA FOTO COPY
// =========================

$queryFC = "SELECT * FROM fotocopy_locations ORDER BY id DESC";
$resultFC = mysqli_query($koneksi, $queryFC);

if (!$resultFC) {
    die("QUERY ERROR (FOTOCOPY): " . mysqli_error($koneksi));
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Mahasiswa</title>

<!-- LEAFLET CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<!-- ROUTING MACHINE CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: radial-gradient(circle at top, #00c4cc 0%, #111111 60%);
        min-height: 100vh;
        color: white;
        overflow-x: hidden;
    }

    .header {
        background: rgba(255,255,255,0.08);
        border-bottom: 2px solid rgba(255,255,255,0.12);
        padding: 20px;
        color: cyan;
        font-size: 26px;
        text-align: center;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-shadow: 0 0 8px cyan;
    }

    .container {
        display: flex;
        gap: 30px;
        width: 95%;
        margin: auto;
        margin-top: 40px;
    }

    .left {
        width: 40%;
    }

    .right {
        width: 60%;
    }

    .card {
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.15);
        backdrop-filter: blur(25px);
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
        transition: 0.3s;
    }

    .fc-item {
        padding: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        cursor: pointer;
    }

    .fc-item:hover {
        background: rgba(255,255,255,0.1);
    }

    .popup-box {
        background: rgba(255,255,255,0.15);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        display: none;
        box-shadow: 0 0 15px cyan;
    }

    input {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: none;
        margin-top: 8px;
        font-size: 14px;
    }

    button {
        background: #00eaff;
        color: black;
        padding: 12px;
        border: none;
        width: 100%;
        margin-top: 15px;
        font-weight: 600;
        border-radius: 12px;
        cursor: pointer;
    }

    #mapBox {
        width: 100%;
        height: 450px;
        margin-top: 25px;
        border-radius: 18px;
        overflow: hidden;
        display: none;
        box-shadow: 0 0 20px cyan;
    }
    /* ==== FIX PANEL RUTE LEAFLET AGAR TERBACA ==== */
.leaflet-routing-container {
    background: #ffffff !important;
    color: #000 !important;
    font-weight: 600;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
}

.leaflet-routing-alt {
    background: #ffffff !important;
    color: #000 !important;
}

.leaflet-routing-instructions {
    background: #ffffff !important;
    color: #000 !important;
}

.leaflet-routing-instruction span {
    color: #000 !important;
}

.leaflet-routing-geocoders input {
    color: #000 !important;
}

/* Icon teks langkah-langkah */
.leaflet-routing-icon,
.leaflet-routing-instruction-text {
    color: #000 !important;
}

/* JUDUL NAMA TOKO DI ATAS ROUTE */
.leaflet-routing-container h2,
.leaflet-routing-container h3 {
    color: #000 !important;
}

</style>

</head>
<body>

<div class="header">Dashboard Mahasiswa</div>

<div class="container">

    <!-- LEFT SIDE -->
    <div class="left">

        <div class="card">
            <h2>Halo, <?= htmlspecialchars($nama); ?> 👋</h2>
            <p><b>Email:</b> <?= htmlspecialchars($email); ?></p>
            <p><b>Role:</b> <?= htmlspecialchars($role); ?></p>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="card">
            <h2>📌 Daftar Lokasi Fotocopy</h2>

            <?php while ($fc = mysqli_fetch_assoc($resultFC)) { ?>
                <div class="fc-item"
                     onclick="openPopup(<?= $fc['latitude']; ?>, <?= $fc['longitude']; ?>, '<?= $fc['nama_toko']; ?>', '<?= htmlspecialchars($fc['alamat']); ?>')">
                    <b><?= htmlspecialchars($fc['nama_toko']); ?></b><br>
                    <small><?= htmlspecialchars($fc['alamat']); ?></small>
                </div>
            <?php } ?>
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="right">

        <!-- POPUP BOX -->
        <div id="popupBox" class="popup-box"></div>

        <!-- MAP -->
        <div id="mapBox"></div>

    </div>
</div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- ROUTING MACHINE -->
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
let map;
let routingControl;

// ============================================================
// POPUP DETAIL TOKO + MENU INPUT ALAMAT
// ============================================================
function openPopup(lat, lng, nama, alamat) {
    let popup = document.getElementById('popupBox');

    popup.style.display = "block";

    popup.innerHTML = `
        <h3>${nama}</h3>
        <p>${alamat}</p>
        
        <label><b>Masukkan Alamat / Koordinat Anda:</b></label>
        <input id="manualLat" type="text" placeholder="Latitude Anda (opsional)">
        <input id="manualLng" type="text" placeholder="Longitude Anda (opsional)">
        
        <button onclick="showRoute(${lat}, ${lng})">Tampilkan Rute</button>
    `;
}

// ============================================================
// MAP + ROUTE
// ============================================================
function showRoute(destLat, destLng) {

    let manualLat = document.getElementById("manualLat").value;
    let manualLng = document.getElementById("manualLng").value;

    document.getElementById("mapBox").style.display = "block";

    if (!map) {
        map = L.map('mapBox').setView([destLat, destLng], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    }

    function startRouting(userLat, userLng) {

        if (routingControl) {
            map.removeControl(routingControl);
        }

        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userLat, userLng),
                L.latLng(destLat, destLng)
            ],
            routeWhileDragging: false,
            addWaypoints: false
        }).addTo(map);

        map.setView([destLat, destLng], 15);
    }

    // Jika user isi manual
    if (manualLat !== "" && manualLng !== "") {
        startRouting(parseFloat(manualLat), parseFloat(manualLng));
        return;
    }

    // Jika GPS digunakan
    navigator.geolocation.getCurrentPosition(
        pos => startRouting(pos.coords.latitude, pos.coords.longitude),
        () => alert("Lokasi tidak dapat diambil. Isi latitude/longitude manual.")
    );
}
</script>

</body>
</html>
