<?php
// Mendapatkan angka bulan saat ini (1-12)
$angka_bulan = date("n");
// Mendapatkan tahun saat ini (untuk cek kabisat di Februari)
$tahun = date("Y");

$nama_bulan = "";
$jumlah_hari = 0;

// Switch untuk menentukan NAMA BULAN (seperti contoh switch01.php)
switch ($angka_bulan) {
    case 1: $nama_bulan = "Januari"; break;
    case 2: $nama_bulan = "Februari"; break;
    case 3: $nama_bulan = "Maret"; break;
    case 4: $nama_bulan = "April"; break;
    case 5: $nama_bulan = "Mei"; break;
    case 6: $nama_bulan = "Juni"; break;
    case 7: $nama_bulan = "Juli"; break;
    case 8: $nama_bulan = "Agustus"; break;
    case 9: $nama_bulan = "September"; break;
    case 10: $nama_bulan = "Oktober"; break;
    case 11: $nama_bulan = "November"; break;
    case 12: $nama_bulan = "Desember"; break;
}

// Switch untuk menentukan JUMLAH HARI
switch ($angka_bulan) {
    case 2: // Februari
        // Cek tahun kabisat
        if (($tahun % 400 == 0) || (($tahun % 100 != 0) && ($tahun % 4 == 0))) {
            $jumlah_hari = 29;
        } else {
            $jumlah_hari = 28;
        }
        break;

    case 4: // April
    case 6: // Juni
    case 9: // September
    case 11: // November
        $jumlah_hari = 30;
        break;

    default: // Semua bulan lainnya (1, 3, 5, 7, 8, 10, 12)
        $jumlah_hari = 31;
}

echo "Bulan saat ini adalah <b>$nama_bulan $tahun</b>.<br>";
echo "Jumlah hari dalam bulan ini adalah <b>$jumlah_hari hari</b>.";
?>