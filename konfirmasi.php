<?php
session_start();
require 'koneksi/koneksi.php';
include 'header.php';

if (empty($_SESSION['USER'])) {
    echo '<script>alert("Harap Login");window.location="index.php"</script>';
    exit;
}

// Mengambil kode_booking dari URL dan menghindari SQL Injection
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

// Hitung ulang total harga agar sesuai dengan database
$total_harga = $hasil['lama_sewa'] * $isi['harga'];
?>
<br><br>
<div class="container">
<div class="row">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body text-center">
                <h3>Pembayaran Dapat Melalui :</h3>
                <hr/>
                <p> BRI 2132131246 A/N Rental Dirga </p>
            </div>
        </div>
    </div>
    <div class="col-sm-8">
         <div class="card">
           <div class="card-body">
               <form method="post" action="koneksi/proses.php?id=konfirmasi" onsubmit="return cekNominal()">
                    <table class="table">
                        <tr>
                            <td>Kode Booking</td>
                            <td> :</td>
                            <td><?= htmlspecialchars($hasil['kode_booking']); ?></td>
                        </tr>
                        <tr>
                            <td>No Rekening</td>
                            <td> :</td>
                            <td>
                                <input type="text" name="no_rekening" required class="form-control" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            </td>
                        </tr>
                        <tr>
                            <td>Atas Nama</td>
                            <td> :</td>
                            <td>
                                <input type="text" name="nama" required class="form-control" 
                                oninput="this.value = this.value.replace(/[^A-Za-z- ]/g, '');">
                            </td>
                        </tr>
                        <tr>
                            <td>Nominal</td>
                            <td> :</td>
                            <td>
                                <input type="text" id="nominal" name="nominal" required class="form-control" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                <small id="notif" class="text-danger"></small>
                            </td>
                        </tr>
                        <tr>
                            <td>Tanggal Transfer</td>
                            <td> :</td>
                            <td><input type="date" name="tgl" required class="form-control"></td>
                        </tr>
                        <tr>
                            <td>Total yang Harus Dibayar</td>
                            <td> :</td>
                            <td>Rp. <span id="total_harga"><?= number_format($total_harga); ?></span></td>
                        </tr>
                    </table>
                    <input type="hidden" name="id_booking" value="<?= htmlspecialchars($hasil['id_booking']); ?>">
                    <input type="hidden" id="total_harga_value" value="<?= $total_harga; ?>">
                    <button type="submit" class="btn btn-primary float-right">Kirim</button>
               </form>
           </div>
         </div> 
    </div>
</div>
</div>
<br><br><br>

<script>
function cekNominal() {
    var nominal = parseInt(document.getElementById('nominal').value);
    var total_harga = parseInt(document.getElementById('total_harga_value').value);

    if (isNaN(nominal) || nominal < total_harga) {
        document.getElementById('notif').innerText = "Nominal harus sama atau lebih dari total harga!";
        return false;
    }
    return true;
}
</script>

<?php include 'footer.php'; ?>
    