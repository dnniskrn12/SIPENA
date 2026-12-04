<?php 
require "../../config/config.php"; 

// Ambil nilai dari parameter GET
$npmMember = $_GET["id"] ?? null; // Menggunakan null coalescing operator untuk menghindari undefined index

// Pastikan $npmMember tidak kosong
if ($npmMember) {
    // Panggil fungsi deleteMember untuk menghapus member
    if (deleteMember($npmMember) > 0) {
        echo "<script>
        alert('Member berhasil dihapus!');
        document.location.href = 'member.php'; // Ganti dengan halaman yang sesuai
        </script>";
    } else {
        echo "<script>
        alert('Member gagal dihapus!');
        document.location.href = 'member.php'; // Ganti dengan halaman yang sesuai
        </script>";
    }
} else {
    echo "<script>
    alert('ID member tidak ditemukan!');
    document.location.href = 'member.php'; // Ganti dengan halaman yang sesuai
    </script>";
}
?>