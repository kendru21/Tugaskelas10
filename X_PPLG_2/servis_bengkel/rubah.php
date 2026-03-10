<?php 
include 'proses.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data berdasarkan ID
$query = "SELECT * FROM catatan_bengkel WHERE id_servis='$id'";
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);

// Jika tombol simpan ditekan
if (isset($_POST['dor'])) {

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $keluhan = $_POST['keluhan'];

    $query = "UPDATE catatan_bengkel 
              SET Nama='$nama', 
              Keluhan='$keluhan'
              WHERE id_servis='$id'";

    mysqli_query(db(), $query);

    header("Location: index.php");
    exit;
}
?>

<html>
    <head>
        <title>Edit Riwayat Servis</title>
    </head>
    <body>
        <h1>Rubah Riwayat</h1>
        <h3>Pastikan data benar sebelum menyimpan</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $x['id_servis']; ?>">
            <label>Nama Pelanggan:</label><br>
            <input type="text" name="nama" value="<?= $x['Nama']; ?>" required>
            <br><br>
            <label>Keluhan:</label><br>
            <input type="text" name="keluhan" value="<?= $x['Keluhan']; ?>" required>
            <br><br>
            <input type="submit" name="dor" value="Simpan Perubahan">
            <a href="index.php">Batal</a>
        </form>
    </body>
</html>