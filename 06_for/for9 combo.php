<?php
echo "<select name='tahun'>";
for ($tahun = 1950; $tahun <= 2023; $tahun++)
{
    echo "<option value='".$tahun."'>".$tahun."</option>";
}
echo "</select>";
?>