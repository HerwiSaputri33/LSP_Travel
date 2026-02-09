<?php

// Daftar paket travel dan harganya
$travel = [
  "Paket A" => 600000,
  "Paket B" => 700000,
  "Paket C" => 800000
];

// Mengambil data dari form (POST), jika belum ada beri nilai kosong
$notransaksi = $_POST['notransaksi'] ?? "";
$nama = $_POST['nama'] ?? "";
$tanggal = $_POST['tanggal'] ?? "";

$pilihpaket = $_POST['pilihpaket'] ?? "";
$hargapaket = $travel[$pilihpaket] ?? ""; // Ambil harga sesuai paket
$jumlahpaket = $_POST['jumlahpaket'] ?? "";
$tambahan = $_POST['tambahan'] ?? "";
$total = $_POST['total-harga'] ?? "";
$pembayaran = $_POST['pembayaran'] ?? "";

// Inisialisasi variabel perhitungan
$totalharga = 0;
$kembalian = 0;

// Mengecek apakah form dikirim dengan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  // Jika tombol Hitung Total atau Hitung Kembalian ditekan
  if (isset($_POST['hitung-total']) || isset($_POST['hitungkembalian'])) {
    // Menghitung total harga
    // (harga paket x jumlah paket) + biaya tambahan
    $totalharga = ($hargapaket * (int)$jumlahpaket) + (int)$tambahan;
  }

  // Jika tombol Hitung Kembalian ditekan
  if (isset($_POST['hitungkembalian'])) {
    // Menghitung kembalian
    $kembalian = (int)$pembayaran - (int)$totalharga;
  }

  // Jika tombol Simpan Transaksi ditekan
  if (isset($_POST['simpan'])) {

    // Menampilkan popup dan redirect ke index.php
    echo "
      <script>
        alert('Transaksi berhasil disimpan');
        window.location.href = 'index.php';
      </script>
    ";
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header text-center fw-bold">
        Transaksi
      </div>

      <div class="card-body">
        <!-- Form Transaksi -->
        <form method="POST">

          <!-- No Transaksi -->
          <label class="form-label">No Transaksi</label>
          <input type="number" name="notransaksi" class="form-control" value="<?= $notransaksi ?>">

          <!-- Nama Customer -->
          <label class="form-label">Nama Customer</label>
          <input type="text" name="nama" class="form-control" value="<?= $nama ?>">

          <!-- Tanggal -->
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">

          <!-- Pilih Paket -->
          <label class="form-label">Pilih Paket</label>
          <select name="pilihpaket" class="form-select" onchange="this.form.submit()">
            <option value="">-Pilih Paket-</option>

            <!-- Loop data paket -->
            <?php foreach ($travel as $namapaket => $harga): ?>
              <option value="<?= $namapaket ?>"
                <?= ($pilihpaket == $namapaket) ? 'selected' : '' ?>>
                <?= $namapaket ?>
              </option>
            <?php endforeach ?>
          </select>

          <!-- Harga Paket -->
          <label class="form-label">Harga</label>
          <input type="text" name="harga" class="form-control" value="<?= $hargapaket ?>" readonly>

          <!-- Jumlah Paket -->
          <label class="form-label">Jumlah Paket</label>
          <input type="text" name="jumlahpaket" class="form-control" value="<?= $jumlahpaket ?>">

          <!-- Tambahan -->
          <label class="form-label">Tambahan</label>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="0" name="tambahan" <?= ($tambahan == "0") ? "checked" : "" ?>>
            <label class="form-check-label">Tidak Ada</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="50000" name="tamba han" <?= ($tambahan == "50000") ? "checked" : "" ?>>
            <label class="form-check-label">Fotografer</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="100000" name="tambahan" <?= ($tambahan == "100000") ? "checked" : "" ?>>
            <label class="form-check-label">Dron</label>
          </div>

          <!-- Tombol Hitung Total -->
          <div class="mb-3">
            <button type="submit" name="hitung-total" class="btn btn-primary w-100">
              Hitung Total
            </button>
          </div>

          <!-- Total Harga -->
          <label class="form-label">Total Harga</label>
          <input type="text" name="total-harga" value="<?= $totalharga; ?>" class="form-control" readonly>

          <!-- Pembayaran -->
          <label class="form-label">Pembayaran</label>
          <input type="text" name="pembayaran" class="form-control" value="<?= $pembayaran ?>">

          <!-- Tombol Hitung Kembalian -->
          <div class="mb-3">
            <button type="submit" name="hitungkembalian" class="btn btn-primary w-100">
              Kembalian
            </button>
          </div>

          <!-- Kembalian -->
          <label class="form-label">Kembalian</label>
          <input type="text" name="kembalian" class="form-control" value="<?= $kembalian ?>" readonly>

          <!-- Tombol Simpan -->
          <div class="mb-3">
            <button type="submit" name="simpan" class="btn btn-primary w-100">
              Simpan Transaksi
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>