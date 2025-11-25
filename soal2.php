<?php
$jumlah = 0;

$x = 1;

while ($x < 25) {

    $y = 1;

    while ($y < 25) {

        $z = 25 - ($x + $y);

        if ($z >= 1) {
            echo "x = $x, y = $y, z = $z <br>";
            $jumlah++;
        }

        $y++;
    }

    $x++;
}

echo "<br><b>Jumlah penyelesaian: $jumlah</b>";
?>
