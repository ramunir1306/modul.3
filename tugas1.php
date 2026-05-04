<!DOCTYPE html>
<html>
<head>
    <title>Hitung Saldo</title>
</head>
<body>

<?php
$saldo_awal = 2000000;
$bunga = 0.03;
$bulan = 11;

// hitung bunga total
$saldo_akhir = $saldo_awal + ($saldo_awal * $bunga * $bulan);

echo "Saldo Awal: Rp " . number_format($saldo_awal,0,",",".") . "<br>";
echo "Bunga per bulan: 3%<br>";
echo "Lama menabung: $bulan bulan<br>";
echo "<b>Saldo Akhir: Rp " . number_format($saldo_akhir,0,",",".") . "</b>";
?>

</body>
</html>
</html>