<?php
// Mengambil data dari form
$jam_kerja = $_POST['jam_kerja'];
$golongan = $_POST['golongan'];

// Aturan penggajian
$upah_lembur_per_jam = 3000;
$batas_jam_normal = 48;
$upah_per_jam = 0;

// Menentukan upah per jam berdasarkan golongan
switch ($golongan) {
    case 'A':
        $upah_per_jam = 4000;
        break;
    case 'B':
        $upah_per_jam = 5000;
        break;
    case 'C':
        $upah_per_jam = 6000;
        break;
    case 'D':
        $upah_per_jam = 7500;
        break;
}

// Perhitungan total upah (sama seperti soal 2)
$total_upah = 0;

if ($jam_kerja > $batas_jam_normal) {
    // Jika ada lembur
    $jam_normal = $batas_jam_normal;
    $jam_lembur = $jam_kerja - $batas_jam_normal;
    
    $upah_normal = $jam_normal * $upah_per_jam;
    $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
    $total_upah = $upah_normal + $upah_lembur;

    echo "Golongan: $golongan (Upah/jam: Rp " . number_format($upah_per_jam, 0, ',', '.') . ",-)<br>";
    echo "Upah normal (48 jam): Rp " . number_format($upah_normal, 0, ',', '.') . ",-<br>";
    echo "Upah lembur ($jam_lembur jam): Rp " . number_format($upah_lembur, 0, ',', '.') . ",-<br>";
    echo "<b>Total Upah: Rp " . number_format($total_upah, 0, ',', '.') . ",-</b>";

} else {
    // Jika tidak ada lembur
    $total_upah = $jam_kerja * $upah_per_jam;
    
    echo "Golongan: $golongan (Upah/jam: Rp " . number_format($upah_per_jam, 0, ',', '.') . ",-)<br>";
    echo "Jam kerja: $jam_kerja jam<br>";
    echo "Tidak ada lembur.<br>";
    echo "<b>Total Upah: Rp " . number_format($total_upah, 0, ',', '.') . ",-</b>";
}
?>