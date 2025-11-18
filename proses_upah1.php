<?php
// Mengambil data jam kerja dari form
$jam_kerja = $_POST['jam_kerja'];

// Aturan penggajian
$upah_per_jam = 2000;
$upah_lembur_per_jam = 3000;
$batas_jam_normal = 48;

$total_upah = 0;

if ($jam_kerja > $batas_jam_normal) {
    // Jika jam kerja lebih dari 48 jam (ada lembur)
    $jam_normal = $batas_jam_normal;
    $jam_lembur = $jam_kerja - $batas_jam_normal;
    
    $upah_normal = $jam_normal * $upah_per_jam;
    $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
    $total_upah = $upah_normal + $upah_lembur;

    echo "Jam kerja normal: $jam_normal jam<br>";
    echo "Upah normal: Rp " . number_format($upah_normal, 0, ',', '.') . ",-<br>";
    echo "Jam lembur: $jam_lembur jam<br>";
    echo "Upah lembur: Rp " . number_format($upah_lembur, 0, ',', '.') . ",-<br>";
    echo "<b>Total Upah: Rp " . number_format($total_upah, 0, ',', '.') . ",-</b>";

} else {
    // Jika jam kerja normal (48 jam atau kurang)
    $total_upah = $jam_kerja * $upah_per_jam;
    
    echo "Jam kerja normal: $jam_kerja jam<br>";
    echo "Tidak ada lembur.<br>";
    echo "<b>Total Upah: Rp " . number_format($total_upah, 0, ',', '.') . ",-</b>";
}
?>