<?php
session_start();

// Cek login + role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Fotocopy</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #00AEEF, #EC008C, #FFF200);
            background-size: 300% 300%;
            animation: bgFlow 12s ease infinite;
            display: flex;
            overflow-x: hidden;
        }

        /* Background bergerak */
        @keyframes bgFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: rgba(17,17,17,0.72);
            backdrop-filter: blur(18px);
            border-left: 3px solid #EC008C;
            color: #fff;
            position: fixed;
            right: 0;
            top: 0;
            transition: 0.4s ease;
            box-shadow: -8px 0 25px rgba(0,0,0,0.25);
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: 85px;
            border-left-color: #00AEEF;
        }

        .sidebar h2 {
            text-align: center;
            margin: 22px 0;
            font-size: 22px;
            letter-spacing: 2px;
            font-weight: 600;
            transition: 0.3s;
            color: #FFF200;
        }

        .sidebar.collapsed h2 {
            opacity: 0;
            transform: translateX(20px);
        }

        /* Menu item */
        .menu-item {
            padding: 16px 22px;
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
            border-right: 4px solid transparent;
        }

        .menu-item i {
            font-size: 22px;
            margin-right: 14px;
            color: #00AEEF;
            transition: 0.3s;
        }

        .menu-text {
            transition: 0.3s;
        }

        .sidebar.collapsed .menu-text {
            opacity: 0;
            transform: translateX(15px);
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-right: 4px solid #EC008C;
            box-shadow: inset 0 0 12px rgba(236,0,140,0.3);
            transform: translateX(-8px);
        }

        /* Logout */
        .logout {
            margin-top: auto;
            background: rgba(185, 28, 28, 0.8);
        }

        .logout:hover {
            background: rgba(220, 38, 38, 0.9);
        }

        /* ===== CONTENT ===== */
        .content {
            padding: 40px;
            width: 100%;
            margin-right: 260px;
            transition: 0.4s ease;
        }

        .sidebar.collapsed ~ .content {
            margin-right: 90px;
        }

        /* Toggle button */
        .toggle-btn {
            position: fixed;
            top: 18px;
            right: 275px;
            font-size: 24px;
            color: #111;
            background: rgba(255,255,255,0.85);
            padding: 10px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 3px 12px rgba(0,0,0,0.25);
            border: 1px solid #ddd;
            z-index: 1000;
        }

        .toggle-btn.glow {
            box-shadow: 0 0 18px #EC008C, 0 0 28px #00AEEF;
        }

        /* Card */
        .card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 14px;
            width: 430px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            margin-top: 15px;
            border-left: 5px solid #00AEEF;
            animation: floatUp 0.8s ease;
        }

        @keyframes floatUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

    </style>
</head>

<body>

    <!-- ===== SIDEBAR KANAN ===== -->
    <div class="sidebar" id="sidebar">

        <h2>ADMIN</h2>

        <div class="menu-area">
            <div class="menu-item" onclick="location.href='admindash.php'">
                <i class="fa-solid fa-house"></i>
                <span class="menu-text">Dashboard</span>
            </div>

            <div class="menu-item" onclick="location.href='crudfotocopy.php'">
                <i class="fa-solid fa-copy"></i>
                <span class="menu-text">CRUD Fotocopy</span>
            </div>
        </div>

        <div class="menu-item logout" onclick="location.href='logout.php'">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="menu-text">Logout</span>
        </div>

    </div>

    <!-- ===== CONTENT ===== -->
    <div class="content">

        <div class="toggle-btn" id="toggleBtn">
            <i class="fa-solid fa-bars"></i>
        </div>

        <h1>Selamat datang, <?php echo $nama; ?> 👋</h1>
        <p>Kelola daftar lokasi fotocopy melalui menu CRUD di sidebar.</p>

        <div class="card">
            <h3>Informasi Sistem</h3>
            <p>Anda sebagai admin dapat menambah, mengedit, dan menghapus daftar lokasi fotocopy.</p>
        </div>

    </div>

    <!-- ===== JavaScript Animasi ===== -->
    <script>
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("toggleBtn");

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");

            toggleBtn.classList.add("glow");
            setTimeout(() => toggleBtn.classList.remove("glow"), 500);

            sidebar.style.transform = "scale(0.96)";
            setTimeout(() => {
                sidebar.style.transform = "scale(1)";
            }, 150);
        });
    </script>

</body>
</html>
