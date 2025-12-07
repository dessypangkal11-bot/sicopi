<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) == 1) {
        $data = mysqli_fetch_assoc($query);

        if (password_verify($password, $data['password'])) {

            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role'] = $data['role'];

            if ($data['role'] === 'admin') {
                header("Location: admin/admindash.php");
                exit();
            } 
            if ($data['role'] === 'mahasiswa') {
                header("Location: mahasiswa/mahasiswadash.php");
                exit();
            }

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email belum terdaftar!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - CMYK Edition</title>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #0d0d0d;
        overflow: hidden;
        animation: fadeBody 1s ease-out;
        color: white;
    }

    @keyframes fadeBody {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* --- PARTICLE BACKGROUND --- */
    .particle {
        position: absolute;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: cyan;
        opacity: 0.5;
        animation: moveParticle linear infinite;
    }

    @keyframes moveParticle {
        0% { transform: translateY(0); opacity: 0.4; }
        100% { transform: translateY(-900px); opacity: 0; }
    }

    /* --- LOGIN BOX --- */
    .container {
        width: 380px;
        padding: 35px;
        border-radius: 20px;
        backdrop-filter: blur(18px);
        background: rgba(255,255,255,0.1);
        border: 2px solid rgba(255,255,255,0.2);
        box-shadow: 0 0 25px rgba(0,255,255,0.3);
        animation: popIn 1s ease;
        position: relative;
        z-index: 2;
    }

    @keyframes popIn {
        from {transform: scale(0.7); opacity: 0;}
        to {transform: scale(1); opacity: 1;}
    }

    /* --- CMYK GLOW BORDER --- */
    .container::before {
        content: "";
        position: absolute;
        inset: -3px;
        z-index: -1;
        background: linear-gradient(130deg, cyan, magenta, yellow);
        border-radius: 20px;
        filter: blur(20px);
        animation: rotateGlow 6s linear infinite;
    }

    @keyframes rotateGlow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: cyan;
        text-shadow: 0 0 10px cyan;
    }

    label {
        color: #fff;
        font-weight: 500;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        margin-bottom: 20px;
        border: none;
        border-radius: 10px;
        background: rgba(255,255,255,0.25);
        backdrop-filter: blur(5px);
        color: white;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
        border-left: 3px solid transparent;
    }

    input:focus {
        background: rgba(255,255,255,0.4);
        border-left: 3px solid cyan;
        box-shadow: 0 0 12px cyan;
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: magenta;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 0 15px magenta;
    }

    button:hover {
        background: #d100b4;
        transform: scale(1.05);
        box-shadow: 0 0 25px magenta;
    }

    p {
        margin-top: 16px;
        text-align: center;
        font-size: 14px;
    }

    a {
        color: yellow;
        font-weight: bold;
        text-shadow: 0 0 5px yellow;
    }

    /* ERROR NOTIFICATION */
    .error {
        background: rgba(255,0,0,0.25);
        padding: 12px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 15px;
        border-left: 3px solid red;
    }
</style>
</head>

<body>

<!-- PARTICLE EFFECT -->
<script>
for(let i = 0; i < 30; i++){
    let p = document.createElement("div");
    p.classList.add("particle");

    let size = Math.random() * 6 + 4;
    p.style.width = size + "px";
    p.style.height = size + "px";

    p.style.left = Math.random() * window.innerWidth + "px";
    p.style.top = (Math.random() * window.innerHeight + 200) + "px";

    p.style.animationDuration = (Math.random() * 6 + 3) + "s";

    document.body.appendChild(p);
}
</script>

<!-- LOGIN FORM -->
<div class="container">

    <h2>LOGIN</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Register</a></p>
</div>

<script>
/* INPUT GLOW ANIMATION */
document.querySelectorAll("input").forEach(input => {
    input.addEventListener("mousemove", e => {
        let x = e.offsetX;
        input.style.background = `rgba(255,255,255,0.3)`;
    });

    input.addEventListener("mouseleave", () => {
        input.style.background = "rgba(255,255,255,0.25)";
    });
});
</script>

</body>
</html>
