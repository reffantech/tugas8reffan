<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Array Map</title>
</head>
<body>
    <h2>Kalkulator Sederhana (array_map)</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Angka pertama" required>
        <input type="number" name="angka2" placeholder="Angka kedua" required>
        <select name="operasi">
            <option value="tambah">+</option>
            <option value="kurang">-</option>
            <option value="kali">×</option>
            <option value="bagi">÷</option>
        </select>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $angka1 = [$_POST['angka1']];
        $angka2 = [$_POST['angka2']];
        $operasi = $_POST['operasi'];

        // fungsi kalkulator
        function kalkulator($a, $b, $op) {
            switch ($op) {
                case 'tambah': return $a + $b;
                case 'kurang': return $a - $b;
                case 'kali':   return $a * $b;
                case 'bagi':   return ($b != 0) ? $a / $b : "Error: Bagi 0";
                default:       return "Operasi tidak dikenal";
            }
        }

        // array_map
        $hasil = array_map(function($a, $b) use ($operasi) {
            return kalkulator($a, $b, $operasi);
        }, $angka1, $angka2);

        echo "<h3>Hasil: " . $hasil[0] . "</h3>";
    }
    ?>
</body>
</html>
