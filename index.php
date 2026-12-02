<?php
include "koneksi.php";

// Proses tambah pegawai
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_pegawai'] ?? '');
    $kontak = trim($_POST['nomor_kontak'] ?? '');
    $jabatan = $_POST['jabatan'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($nama !== '' && $kontak !== '' &&
        $jabatan !== '' && $status !== '') {

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO pegawai
            (nama_pegawai, nomor_kontak, jabatan, status)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "ssss", $nama, $kontak, $jabatan, $status
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            echo "Gagal menyimpan data: " . mysqli_error($koneksi);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Semua kolom wajib diisi.";
    }
}

// Ambil data pegawai
$query = mysqli_query($koneksi, "SELECT * FROM pegawai");
if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff & Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Data Pegawai Restoran</h1>
    <p>Pengelolaan data Chef, Waiter, dan Kasir</p>

    <hr>

    <h2>Tambah Data Pegawai</h2>

    <form method="POST" action="index.php">
        <label>Nama Pegawai:</label><br>
        <input type="text" name="nama_pegawai"
               placeholder="Masukkan nama" required>
        <br><br>

        <label>Nomor Kontak:</label><br>
        <input type="text" name="nomor_kontak"
               placeholder="Masukkan nomor kontak" required>
        <br><br>

        <label>Jabatan:</label>
        <select name="jabatan" required>
            <option value="">-- Pilih Jabatan --</option>
            <option value="Chef">Chef</option>
            <option value="Waiter">Waiter</option>
            <option value="Kasir">Kasir</option>
        </select>
        <br><br>

        <label>Status:</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
        </select>
        <br><br>

        <button type="submit" name="simpan">Tambah Pegawai</button>
        <button type="reset">Reset</button>
    </form>

    <hr>

    <h2>Daftar Pegawai</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pegawai</th>
            <th>Nomor Kontak</th>
            <th>Jabatan</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['nama_pegawai']) ?></td>
            <td><?= htmlspecialchars($data['nomor_kontak']) ?></td>
            <td><?= htmlspecialchars($data['jabatan']) ?></td>
            <td><?= htmlspecialchars($data['status']) ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="5">Belum ada data pegawai.</td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>