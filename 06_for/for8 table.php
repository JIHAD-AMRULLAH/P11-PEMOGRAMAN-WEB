<?php
$jumlah = 10;
$jumlah = 6;
echo "<table border='1'>";
for ($baris = 1; $baris <= $jumlah; $baris++)
{
    echo "<tr>";
    for ($kolom = 1; $kolom <= $jumlah; $kolom++)
    {
        echo "<td>...</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>