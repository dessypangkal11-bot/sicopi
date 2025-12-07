<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if (empty($nama) || empty($email) || empty($_POST['password']) || empty($role)) {
        $error = "Semua field wajib diisi.";
    } else {

        $check = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $insert = mysqli_query(
                $koneksi,
                "INSERT INTO users (nama, email, password, role) VALUES ('$nama','$email','$password','$role')"
            );

            if ($insert) {
                header("Location: login.php?status=registered");
                exit();
            } else {
                $error = "Gagal registrasi!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

<style>
    * {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    box-sizing: border-box;
}

body {
    height: 100vh;
    background: linear-gradient(130deg, 
        #00c8ff, /* Cyan */
        #ff00a8, /* Magenta */
        #ffe600, /* Yellow */
        #000000  /* Black */
    );
    background-size: 300% 300%;
    animation: bgMove 10s infinite alternate ease-in-out;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* Animasi background bergerak */
@keyframes bgMove {
    0% { background-position: 0% 40%; }
    50% { background-position: 100% 60%; }
    100% { background-position: 0% 40%; }
}

/* Card container */
.container {
    width: 420px;
    padding: 35px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(16px);
    border: 2px solid rgba(255, 255, 255, 0.4);
    box-shadow: 
        0 0 20px rgba(0, 200, 255, 0.6),
        0 0 30px rgba(255, 0, 150, 0.5);
    animation: floatCard 4s infinite ease-in-out;
}

@keyframes floatCard {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

h2 {
    text-align: center;
    color: #fff;
    text-shadow: 0 0 10px #ffe600;
    margin-bottom: 20px;
    font-size: 28px;
}

/* Label */
label {
    color: white;
    font-weight: 600;
}

/* Input & select */
input, select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 20px;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 15px;
    color: #000;
    background: rgba(255, 255, 255, 0.6);
    transition: 0.25s;
}

input:focus, select:focus {
    background: #fff;
    box-shadow:
        0 0 12px #00c8ff,
        0 0 18px #ff00a8,
        0 0 25px #ffe600;
}

/* Button dengan efek neon + ripple */
button {
    width: 100%;
    padding: 14px;
    background: #000;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 
        0 0 12px cyan,
        0 0 16px magenta;
}

button:hover {
    transform: scale(1.04);
    box-shadow: 
        0 0 18px cyan,
        0 0 25px magenta,
        0 0 28px yellow;
}

/* Ripple pada tombol */
button .ripple {
    position: absolute;
    background: rgba(255,255,255,0.8);
    transform: translate(-50%, -50%);
    border-radius: 50%;
    animation: rippleEffect 0.6s linear;
}

@keyframes rippleEffect {
    from { width: 0; height: 0; opacity: 1; }
    to { width: 300px; height: 300px; opacity: 0; }
}

/* Error box */
.error {
    color: #fff;
    background: rgba(255, 0, 80, 0.6);
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 15px;
    box-shadow: 0 0 12px red;
}

/* Floating neon circles */
.circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    opacity: 0.7;
    animation: moveCircle 7s infinite alternate ease-in-out;
}

.c1 { width: 220px; height: 220px; background: #00c8ff; top: 8%; left: 8%; }
.c2 { width: 200px; height: 200px; background: #ff00a8; bottom: 10%; right: 12%; }
.c3 { width: 180px; height: 180px; background: #ffe600; top: 50%; left: 70%; }

@keyframes moveCircle {
    0%   { transform: translate(0,0); }
    50%  { transform: translate(30px, -40px); }
    100% { transform: translate(-20px, 30px); }
}

p {
    margin-top: 15px;
    text-align: center;
    color: #fff;
}

a {
    color: #ffe600;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="circle c1"></div>
<div class="circle c2"></div>

<div class="container">

    <h2>Register Akun</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">

        <label>Nama Lengkap:</label>
        <input type="text" name="nama" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Pilih Role:</label>
        <select name="role" required>
            <option value="mahasiswa">Mahasiswa</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>

<script>
   // Efek floating pada input saat hover
document.querySelectorAll("input, select").forEach(el => {
    el.addEventListener("mouseenter", () => {
        el.style.transform = "scale(1.03)";
        el.style.boxShadow = "0 0 18px cyan, 0 0 25px magenta, 0 0 28px yellow";
    });

    el.addEventListener("mouseleave", () => {
        el.style.transform = "scale(1)";
        el.style.boxShadow = "none";
    });
});

// Ripple button animation
const btn = document.querySelector("button");
btn.addEventListener("click", function(e) {
    let ripple = document.createElement("span");
    ripple.classList.add("ripple");
    ripple.style.left = e.clientX - e.target.offsetLeft + "px";
    ripple.style.top = e.clientY - e.target.offsetTop + "px";
    this.appendChild(ripple);

    setTimeout(() => { ripple.remove(); }, 600);
});

// Circle movement randomizer (biar neon hidup)
document.querySelectorAll('.circle').forEach(circle => {
    setInterval(() => {
        circle.style.transform =
            `translate(${Math.random()*40 - 20}px, ${Math.random()*40 - 20}px)`;
    }, 2000);
});
</script>

</body>
</html>
