<!DOCTYPE html>
<html>
<head>
    <title>Kerucut</title>
</head>
<body>

<?php
$r = 7;  // jari-jari
$s = 10; // garis pelukis
$phi = 3.14;

// luas alas
$luas_alas = $phi * $r * $r;

// luas permukaan
$luas_permukaan = ($phi * $r * $r) + ($phi * $r * $s);

echo "Jari-jari: $r <br>";
echo "Garis pelukis: $s <br><br>";

echo "Luas Alas = $luas_alas <br>";
echo "Luas Permukaan = $luas_permukaan";
?>

</body>
</html>