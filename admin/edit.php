<?php
include '../koneksi.php';

// Cek apakah ada ID yang dikirim
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// Ambil data dari database
$query = "SELECT * FROM fotocopy_locations WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("QUERY ERROR: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Proses Update
if (isset($_POST['update'])) {
    $nama_toko = $_POST['nama_toko'];
    $alamat = $_POST['alamat'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $jam_buka = $_POST['jam_buka'];
    $jam_tutup = $_POST['jam_tutup'];
    $phone = $_POST['phone'];

    $update = "UPDATE fotocopy_locations SET 
                nama_toko='$nama_toko',
                alamat='$alamat',
                latitude='$latitude',
                longitude='$longitude',
                jam_buka='$jam_buka',
                jam_tutup='$jam_tutup',
                phone='$phone'
               WHERE id='$id'";

    $run = mysqli_query($koneksi, $update);

    if ($run) {
        header("Location: crudfotocopy.php?status=updated");
        exit;
    } else {
        echo "GAGAL UPDATE: " . mysqli_error($koneksi);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Fotocopy</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .container { width: 500px; margin: auto; }
        input, textarea {
            width: 100%; padding: 8px; margin: 6px 0;
        }
        button {
            padding: 10px 15px; background: green; color: #fff; border: none;
            cursor: pointer; margin-top: 10px;
        }
        button:hover { background: darkgreen; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Lokasi Fotocopy</h2>

    <form method="POST">
        <label>Nama Toko</label>
        <input type="text" name="nama_toko" value="<?= $data['nama_toko'] ?>" required>

        <label>Alamat</label>
        <textarea name="alamat" required><?= $data['alamat'] ?></textarea>

        <label>Latitude</label>
        <input type="text" name="latitude" value="<?= $data['latitude'] ?>" required>

        <label>Longitude</label>
        <input type="text" name="longitude" value="<?= $data['longitude'] ?>" required>

        <label>Jam Buka</label>
        <input type="text" name="jam_buka" value="<?= $data['jam_buka'] ?>">

        <label>Jam Tutup</label>
        <input type="text" name="jam_tutup" value="<?= $data['jam_tutup'] ?>">

        <label>No. Telepon</label>
        <input type="text" name="phone" value="<?= $data['phone'] ?>">

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
