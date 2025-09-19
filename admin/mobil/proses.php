<?php
require '../../koneksi/koneksi.php';
$title_web = 'Tambah Mobil';
include '../header.php';
if (empty($_SESSION['USER'])) {
    session_start();
}

if ($_GET['aksi'] == 'tambah') {
    $no_plat = $_POST['no_plat'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];
    $gambar = $_FILES['gambar']['name'];

    // Cek apakah no_plat atau gambar sudah ada
    $cek = $koneksi->prepare("SELECT * FROM mobil WHERE no_plat = ? OR gambar = ?");
    $cek->execute([$no_plat, $gambar]);

    if ($cek->rowCount() > 0) {
        echo '<script>alert("Nomor plat sudah ada! Silakan gunakan data lain.");window.location="tambah.php"</script>';
        exit();
    }

    $allowedImageType = ["image/gif", "image/jpeg", "image/png", "image/webp"];
    $filetype = mime_content_type($_FILES['gambar']['tmp_name']);
    
    if (!in_array($filetype, $allowedImageType) || $_FILES['gambar']["size"] > 4096 * 1024) {
        echo '<script>alert("Format gambar tidak valid atau ukuran terlalu besar!");window.location="tambah.php"</script>';
        exit();
    }

    $dir = '../../assets/image/';
    $temp = explode(".", $_FILES["gambar"]["name"]);
    $newfilename = round(microtime(true)) . '.' . end($temp);
    $target_path = $dir . $newfilename;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
        $sql = "INSERT INTO mobil (no_plat, merk, harga, deskripsi, status, gambar) VALUES (?,?,?,?,?,?)";
        $row = $koneksi->prepare($sql);
        $row->execute([$no_plat, $merk, $harga, $deskripsi, $status, $newfilename]);
        echo '<script>alert("Sukses");window.location="mobil.php"</script>';
    } else {
        echo '<script>alert("Gagal mengupload gambar!");window.location="tambah.php"</script>';
    }
}

if ($_GET['aksi'] == 'edit') {
    $id = $_GET['id'];
    $no_plat = $_POST['no_plat'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];
    $gambar_lama = $_POST['gambar_cek'];
    
    // Validasi duplikasi no_plat saat edit
    $cek = $koneksi->prepare("SELECT * FROM mobil WHERE no_plat = ? AND id_mobil != ?");
    $cek->execute([$no_plat, $id]);
    if ($cek->rowCount() > 0) {
        echo '<script>alert("Nomor plat sudah ada! Silakan gunakan yang lain.");window.location="edit.php?id=' . $id . '"</script>';
        exit();
    }
    
    if ($_FILES['gambar']['size'] > 0) {
        $allowedImageType = ["image/gif", "image/jpeg", "image/png", "image/webp"];
        $filetype = mime_content_type($_FILES['gambar']['tmp_name']);
        
        if (!in_array($filetype, $allowedImageType) || $_FILES['gambar']["size"] > 4096 * 1024) {
            echo '<script>alert("Format gambar tidak valid atau ukuran terlalu besar!");window.location="edit.php?id=' . $id . '"</script>';
            exit();
        }

        $dir = '../../assets/image/';
        $temp = explode(".", $_FILES["gambar"]["name"]);
        $newfilename = round(microtime(true)) . '.' . end($temp);
        $target_path = $dir . $newfilename;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
            if (file_exists($dir . $gambar_lama)) {
                unlink($dir . $gambar_lama);
            }
            $gambar = $newfilename;
        } else {
            echo '<script>alert("Gagal mengupload gambar!");window.location="edit.php?id=' . $id . '"</script>';
            exit();
        }
    } else {
        $gambar = $gambar_lama;
    }

    $sql = "UPDATE mobil SET no_plat = ?, merk = ?, harga = ?, deskripsi = ?, status = ?, gambar = ? WHERE id_mobil = ?";
    $row = $koneksi->prepare($sql);
    $row->execute([$no_plat, $merk, $harga, $deskripsi, $status, $gambar, $id]);

    echo '<script>alert("Sukses");window.location="mobil.php"</script>';
}

if (!empty($_GET['aksi'] == 'hapus')) {
    $id = $_GET['id'];
    $gambar = $_GET['gambar'];

    unlink('../../assets/image/' . $gambar);
    
    $sql = "DELETE FROM mobil WHERE id_mobil = ?";
    $row = $koneksi->prepare($sql);
    $row->execute([$id]);

    echo '<script>alert("Sukses hapus");window.location="mobil.php"</script>';
}