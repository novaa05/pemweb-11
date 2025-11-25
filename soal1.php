<?php
if (isset($_POST['hitung'])) {

    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];

    $i = 1;

    while ($i <= $bulan) {

        // Hitung bunga
        if ($saldo < 1100000) {
            $bunga = 0.03 * $saldo;
        } else {
            $bunga = 0.04 * $saldo;
        }

        // Tambahkan bunga
        $saldo = $saldo + $bunga;

        // Kurangi biaya admin
        $saldo = $saldo - 9000;

        // Bulan berikut
        $i++;
    }

    echo "<h3>Saldo akhir setelah $bulan bulan: Rp " . number_format($saldo, 0, ',', '.') . "</h3>";
}
?>

<form method="POST">
    <h2>Hitung Saldo Tabungan</h2>
    Saldo Awal : <input type="number" name="saldo" required><br><br>
    Jumlah Bulan : <input type="number" name="bulan" required><br><br>
    <button type="submit" name="hitung">Hitung</button>
</form>
