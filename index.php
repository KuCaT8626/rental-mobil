<?php
session_start();
require 'koneksi/koneksi.php';

// Fetch data mobil
$querymobil = $koneksi->query('SELECT * FROM mobil ORDER BY id_mobil DESC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/index.css?v=<?= time(); ?>">
</head>

<body>
    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- Carousel -->
    <?php if (!empty($querymobil)) : ?>
        <div id="carouselId" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <?php foreach ($querymobil as $key => $isi) : ?>
                    <li data-target="#carouselId" data-slide-to="<?= $key; ?>" class="<?= $key === 0 ? 'active' : ''; ?>"></li>
                <?php endforeach; ?>
            </ol>
            <div class="carousel-inner">
                <?php foreach ($querymobil as $key => $isi) : ?>
                    <div class="carousel-item <?= $key === 0 ? 'active' : ''; ?>">
                        <img src="assets/image/<?= htmlspecialchars($isi['gambar']); ?>" class="d-block w-100" alt="Slide Image">
                        <div class="carousel-caption d-none d-md-block">
                            <h5><?= htmlspecialchars($isi['merk']); ?></h5>
                            <p>Harga: Rp <?= number_format($isi['harga']); ?> / hari</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="carousel-control-prev" href="#carouselId" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselId" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    <?php else : ?>
        <p class="text-center mt-5">Tidak ada data mobil tersedia.</p>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="container-fluid mt-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <!-- Modal Daftar -->
                <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelIdLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modelIdLabel">Pendaftaran Pengguna</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="post" action="koneksi/proses.php?id=daftar">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="nama">Nama Lengkap</label>
                                        <input type="text" name="nama" id="nama" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" name="user" id="username" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" name="pass" id="password" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-primary">Daftar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <?php if (!empty($_SESSION['USER'])) : ?>
                            <h5>Selamat Datang</h5>
                            <p><?= htmlspecialchars($_SESSION['USER']['nama_pengguna']); ?></p>
                            <a href="<?= $_SESSION['USER']['level'] === 'admin' ? 'admin/index.php' : 'blog.php'; ?>" class="btn btn-primary btn-block">Dashboard</a>
                            <a href="admin/logout.php" class="btn btn-danger btn-block">Logout</a>
                        <?php else : ?>
                            <form method="post" action="koneksi/proses.php?id=login">
                                <h5 class="text-center">Login</h5>
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" name="user" id="username" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="pass" id="password" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Login</button>
                                <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#modelId">Daftar</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Cards -->
            <div class="col-md-9">
                <div class="row">
                    <?php if (!empty($querymobil)) : ?>
                        <?php foreach ($querymobil as $isi) : ?>
                            <div class="col-md-4 mb-4">
                                <div class="card shadow h-100">
                                    <img src="assets/image/<?= htmlspecialchars($isi['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($isi['merk']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title font-weight-bold"><?= htmlspecialchars($isi['merk']); ?></h5>
                                        <p class="card-text text-muted">Rp <?= number_format($isi['harga']); ?> / hari</p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <a href="booking.php?id=<?= $isi['id_mobil']; ?>" class="btn btn-success">Booking now!</a>
                                        <a href="detail.php?id=<?= $isi['id_mobil']; ?>" class="btn btn-info">Detail</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-center">Tidak ada mobil tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>