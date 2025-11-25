<form method="POST">
    Masukkan angka N: <input type="number" name="n">
    <button type="submit">Hitung</button>
</form>

<?php
if (isset($_POST['n'])) {

    $N = $_POST['n'];
    $sum = 0;
    $i = 1;

    while ($i <= $N) {
        $sum += $i;
        $i++;
    }

    echo "Jumlah bilangan dari 1 sampai $N = $sum";
}
?>
