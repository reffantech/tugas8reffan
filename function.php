<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Function PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }
        input, select, button {
            padding: 10px;
            margin: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        h3 {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>Kalkulator Function</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka pertama" required>
            <br>
            <input type="number" name="angka2" placeholder="Angka kedua" required>
            <br>
            <select name="operasi">
                <option value="tambah">+</option>
                <option value="kurang">-</option>
                <option value="kali">×</option>
                <option value="bagi">÷</option>
            </select>
            <br>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        // function kalkulator
        function kalkulator($a, $b, $op) {
            switch ($op) {
                case "tambah": return $a + $b;
                case "kurang": return $a - $b;
                case "kali":   return $a * $b;
                case "bagi":   return ($b != 0) ? $a / $b : "Error: Bagi 0";
                default:       return "Operasi tidak dikenal";
            }
        }

        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operasi = $_POST['operasi'];

            $hasil = kalkulator($angka1, $angka2, $operasi);

            echo "<h3>Hasil: $hasil</h3>";
        }
        ?>
    </div>
</body>
</html>
