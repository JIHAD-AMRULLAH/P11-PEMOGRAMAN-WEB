<?php
$saldo = $_POST['saldo'];
$bulan = $_POST['bulan'];

for ($i = 1; $i <= $bulan; $i++) {

    // menentukan bunga per tahun
    if ($saldo < 1100000) {
        $bunga = 0.03;  // 3%
    } else {
        $bunga = 0.04;  // 4%
    }

    // bunga per bulan
    $bunga_bulan = $saldo * $bunga / 12;

    // saldo ditambah bunga
    $saldo = $saldo + $bunga_bulan;

    // biaya admin bulanan
    $saldo = $saldo - 9000;
}

echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. " . number_format($saldo, 0, ',', '.');
?>
