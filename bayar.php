<?php
session_start();
require 'koneksi/koneksi.php';
include 'header.php';

if (empty($_SESSION['USER'])) {
    echo '<script>alert("Harap login !");window.location="index.php"</script>';
    exit;
}

// Ambil kode booking dari URL dan filter input untuk keamanan
$kode_booking = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';

if (!$kode_booking) {
    echo '<script>alert("Kode booking tidak ditemukan!");window.location="index.php"</script>';
    exit;
}

// Ambil data booking berdasarkan kode_booking
$query_booking = $koneksi->prepare("SELECT * FROM booking WHERE kode_booking = :kode_booking");
$query_booking->bindParam(':kode_booking', $kode_booking);
$query_booking->execute();
$hasil = $query_booking->fetch();

if (!$hasil) {
    echo '<script>alert("Data booking tidak ditemukan!");window.location="index.php"</script>';
    exit;
}

// Ambil data mobil berdasarkan id_mobil di booking
$id_mobil = $hasil['id_mobil'];
$query_mobil = $koneksi->prepare("SELECT * FROM mobil WHERE id_mobil = :id_mobil");
$query_mobil->bindParam(':id_mobil', $id_mobil);
$query_mobil->execute();
$isi = $query_mobil->fetch();

if (!$isi) {
    echo '<script>alert("Data mobil tidak ditemukan!");window.location="index.php"</script>';
    exit;
}

// Hitung ulang total harga agar sesuai dengan database
$total_harga = $hasil['lama_sewa'] * $isi['harga'];
?>
<br><br>
<div class="container">
    <div class="row">
        <div class="col-sm-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Pembayaran Dapat Melalui :</h5>
                    <hr/>
                    <p><?= isset($info_web->no_rek) ? $info_web->no_rek : 'Tidak tersedia'; ?></p>
                </div>
            </div>
            <br/>
            <div class="card">
                <div class="card-body" style="background:#ddd">
                    <h5 class="card-title"><?= htmlspecialchars($isi['merk']); ?></h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item <?= ($isi['status'] == 'Tersedia') ? 'bg-primary' : 'bg-danger'; ?> text-white">
                        <i class="fa <?= ($isi['status'] == 'Tersedia') ? 'fa-check' : 'fa-close'; ?>"></i> 
                        Mobil <?= ($isi['status'] == 'Tersedia') ? 'Tersedia' : 'Tidak Tersedia (Pinjam)'; ?>
                    </li>
                    <li class="list-group-item bg-info text-white"><i class="fa fa-check"></i> Free E-toll 50k</li>
                    <li class="list-group-item bg-dark text-white">
                        <i class="fa fa-money"></i> Rp. <?= number_format($isi['harga']); ?>/ hari
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="card">
                <div class="card-body">
                    <table class="table">
                        <tr><td>Kode Booking</td><td> :</td><td><?= htmlspecialchars($hasil['kode_booking']); ?></td></tr>
                        <tr><td>KTP</td><td> :</td><td><?= htmlspecialchars($hasil['ktp']); ?></td></tr>
                        <tr><td>Nama</td><td> :</td><td><?= htmlspecialchars($hasil['nama']); ?></td></tr>
                        <tr><td>Telepon</td><td> :</td><td><?= htmlspecialchars($hasil['no_tlp']); ?></td></tr>
                        <tr><td>Tanggal Sewa</td><td> :</td><td><?= htmlspecialchars($hasil['tanggal']); ?></td></tr>
                        <tr><td>Lama Sewa</td><td> :</td><td><?= htmlspecialchars($hasil['lama_sewa']); ?> hari</td></tr>
                        <tr><td>Total Harga</td><td> :</td><td>Rp. <?= number_format($total_harga); ?></td></tr>
                        <tr><td>Status</td><td> :</td><td><?= htmlspecialchars($hasil['konfirmasi_pembayaran']); ?></td></tr>
                    </table>

                    <?php if ($hasil['konfirmasi_pembayaran'] == 'Belum Bayar') { ?>
                        <a href="konfirmasi.php?id=<?= urlencode($kode_booking); ?>" class="btn btn-primary float-right">Konfirmasi Pembayaran</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br><br>

<?php include 'footer.php'; ?>
