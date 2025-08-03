<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];
$id_buku = (int)$_POST['id_buku'];
$isi = trim($conn->real_escape_string($_POST['isi']));

// Validasi
if ($id_buku <= 0 || $isi == '') {
    header("Location: detail_buku.php?id=$id_buku");
    exit;
}

// Simpan komentar pengguna
$conn->query("INSERT INTO komentar (id_buku, id_user, isi, waktu) VALUES ($id_buku, $id_user, '$isi', NOW())");
$id_komentar_baru = $conn->insert_id;

///////////////////////////////////////////////////////////
// 🔁 Logika Balasan Otomatis Berdasarkan Isi Komentar
///////////////////////////////////////////////////////////

// Fungsi untuk mendeteksi kategori komentar
function deteksiBalasan($komentar) {
    $komentar = strtolower($komentar);

    $positif = [
        'bagus', 'keren', 'mantap', 'hebat', 'menarik', 'suka', 'terbaik',
        'luar biasa', 'inspiratif', 'bermanfaat', 'seru', 'menyenangkan',
        'wow', 'sangat bagus', 'puas', 'recommended', 'top', 'oke banget',
        'kualitasnya bagus', 'fiturnya lengkap', 'desainnya keren', 'thanks', 'terima kasih'
    ];

    $negatif = [
        'jelek', 'kurang', 'bosan', 'membosankan', 'tidak suka', 'tidak menarik',
        'buruk', 'error', 'gagal', 'tidak bisa dibuka', 'tidak berfungsi', 'tidak jalan',
        'nggak bisa', 'lemot', 'salah', 'tidak sesuai', 'hilang', 'rusak', 'tidak lengkap', 'kurang isi'
    ];

    $permintaan = [
        'minta', 'tolong', 'ada ga', 'apakah ada', 'bisa minta', 'request',
        'pengen', 'ingin', 'boleh minta', 'cari', 'butuh', 'mohon',
        'versi lain', 'versi pdf', 'tambahkan'
    ];

    foreach ($positif as $kata) {
        if (str_contains($komentar, $kata)) {
            return "Terima kasih atas komentarnya yang positif! Kami senang Anda menyukai buku ini 😊";
        }
    }

    foreach ($negatif as $kata) {
        if (str_contains($komentar, $kata)) {
            return "Mohon maaf atas ketidaknyamanannya. Kami akan segera memeriksa dan memperbaikinya 🙏";
        }
    }

    foreach ($permintaan as $kata) {
        if (str_contains($komentar, $kata)) {
            return "Terima kasih atas masukannya! Silakan hubungi admin jika Anda ingin request buku lainnya 📚";
        }
    }

    return null; // Tidak ada kecocokan
}

// Jalankan pengecekan balasan otomatis
$balasan = deteksiBalasan($isi);

if ($balasan !== null) {
    // Ambil ID admin dari user dengan username = 'admin'
    $admin = $conn->query("SELECT id FROM user WHERE username = 'admin'")->fetch_assoc();
    $id_admin = $admin ? (int)$admin['id'] : 1;

    $balasan_escaped = $conn->real_escape_string($balasan);
    $conn->query("INSERT INTO balasan_komentar (id_komentar, id_admin, isi, waktu) 
                  VALUES ($id_komentar_baru, $id_admin, '$balasan_escaped', NOW())");
}

// Redirect kembali ke halaman detail buku
header("Location: detail_buku.php?id=$id_buku");
exit;
