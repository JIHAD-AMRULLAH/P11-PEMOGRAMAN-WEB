<?php
$jumbaris = 10;
$jumkolom = 6;
echo "<table border='1'>";
$baris = 1;
while ($baris <= $jumbaris) {
    echo "<tr>";
    $kolom = 1;
    while ($kolom <= $jumkolom) {
        echo "<td>...</td>";
        $kolom++;
    }
    echo "</tr>";
    $baris++;
}
echo "</table>";
?>