<?php
class User {
    public $nama;
    protected $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }
    public function getNama() {
        return $this->nama;
    }

    public function getStatus() {
        return "User";
    }
}

class Pelanggan extends User {
    public $poin = 0;
    public function getStatus() {
        return "Member";
    }

    public function tambahPoin($totalBayar) {
        $this->poin += floor($totalBayar / 10000);
    }
}

class Layanan {
    private $layanan = [
        "GoRide Regular" => 2500,
        "GoRide Prioritas" => 3000,
        "GoCar" => 4500,
        "GoCar XL" => 6000,
        "GoFood" => 2000
    ];

    public function getTarif($jenis) {
        return $this->layanan[$jenis];
    }
}

$dataTerakhir = null;
$alertMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Trim sudah dihapus, langsung mengambil nilai inputan
    $nama = $_POST['nama'];
    $noHp = $_POST['noHp'];
    $jarak = $_POST['jarak'];
    $layananDipilih = $_POST['layanan'];
    $metodeBayar = $_POST['metode_bayar'];

    if (empty($nama)) {
        $alertMessage = "Nama tidak boleh kosong";
    } elseif (strlen($noHp) < 10) {
        $alertMessage = "No HP minimal 10 digit";
    } elseif ($jarak <= 0) {
        $alertMessage = "Jarak harus lebih dari 0";
    }

    if (empty($alertMessage)) {
        $pelanggan = new Pelanggan($nama, $noHp);
        $layanan = new Layanan();

        $tarif = $layanan->getTarif($layananDipilih);
        $subtotal = $jarak * $tarif;
        $diskon = 0;

        if ($subtotal > 50000) {
            $diskon = $subtotal * 0.05;
        }

        $biayaAdmin = 0;
        if ($metodeBayar == "E-Wallet") {
            $biayaAdmin = 1000;
        }

        $totalBayar = ($subtotal - $diskon) + $biayaAdmin;
        $pelanggan->tambahPoin($totalBayar);

        $dataTerakhir = [
            'nama' => $nama,
            'status' => $pelanggan->getStatus(),
            'layanan' => $layananDipilih,
            'jarak' => $jarak,
            'tarif' => $tarif,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'metode_bayar' => $metodeBayar,
            'biaya_admin' => $biayaAdmin,
            'totalBayar' => $totalBayar
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>OJOL</title>
</head>
<body>

<?php 
if (!empty($alertMessage)) {
    echo "<script>alert('$alertMessage');</script>";
}
?>

<div class="container">
    <div class="card">
        <h1>OJOL</h1>
        <form method="POST">    
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="noHp" required>
            </div>

            <div class="form-group">
                <label>Jarak Tempuh (Km)</label>
                <input type="number" name="jarak" min="1" required>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="layanan">
                    <option value="GoRide Regular">GoRide Regular</option>
                    <option value="GoRide Prioritas">GoRide Prioritas</option>
                    <option value="GoCar">GoCar</option>
                    <option value="GoCar XL">GoCar XL</option>
                    <option value="GoFood">GoFood</option>
                </select>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_bayar">
                    <option value="Cash">Cash</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
            </div>

            <button type="submit">Hitung Biaya</button>
            <a class="reset" href="index.php">Hapus Bukti</a>
        </form>
    </div>

    <?php if ($dataTerakhir !== null) { ?>
    <div class="card struk">
        <h2>Bukti Pembayaran</h2>
        <p><strong>Nama</strong> <span><?= $dataTerakhir['nama']; ?></span></p>
        <p><strong>Status</strong> <span class="member"><?= $dataTerakhir['status']; ?></span></p>
        <p><strong>Layanan</strong> <span><?= $dataTerakhir['layanan']; ?></span></p>
        <p><strong>Jarak</strong> <span><?= $dataTerakhir['jarak']; ?> Km</span></p>
        <p><strong>Tarif / Km</strong> <span>Rp <?= $dataTerakhir['tarif']; ?></span></p>
        <p><strong>Subtotal</strong> <span>Rp <?= $dataTerakhir['subtotal']; ?></span></p>
        <p><strong>Diskon Member</strong> <span class="diskon">Rp <?= $dataTerakhir['diskon']; ?></span></p>
        <p><strong>Metode Bayar</strong> <span><?= $dataTerakhir['metode_bayar']; ?></span></p>
        <p><strong>Biaya Admin</strong> <span>Rp <?= $dataTerakhir['biaya_admin']; ?></span></p>
        <div class="total">
            Total Bayar<br>
            Rp <?= $dataTerakhir['totalBayar']; ?>
        </div>
    </div>
    <?php } ?>
</div>

</body>
</html>