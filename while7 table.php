<?php
echo "<table border='1' cellpadding='5'>";

$baris = 1;
while ($baris <= 5) {

    echo "<tr>";

    $kolom = 1;
    while ($kolom <= 5) {
        echo "<td>$baris , $kolom</td>";
        $kolom++;
    }

    echo "</tr>";
    $baris++;
}

echo "</table>";
?>
