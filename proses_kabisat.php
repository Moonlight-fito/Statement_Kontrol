<?php
// Mengambil data tahun dari form
$tahun = $_POST['tahun'];

// Logika untuk mengecek tahun kabisat
// 1. Jika tahun habis dibagi 400, MAKA kabisat.
// 2. Jika tahun TIDAK habis dibagi 400 tapi habis dibagi 100, MAKA BUKAN kabisat.
// 3. Jika tahun TIDAK habis dibagi 100 tapi habis dibagi 4, MAKA kabisat.
// 4. Jika tidak memenuhi semua itu, MAKA BUKAN kabisat.

if (($tahun % 400 == 0) || (($tahun % 100 != 0) && ($tahun % 4 == 0))) {
    echo "Tahun <b>$tahun</b> adalah <b>Tahun Kabisat</b>.";
} else {
    echo "Tahun <b>$tahun</b> adalah <b>Bukan Tahun Kabisat</b>.";
}
?>