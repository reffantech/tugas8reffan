<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Switch PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e3f2fd;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }
        input, select, button {
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #1976d2;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #1565c0;
        }
        h3 {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>Kalkulator Switch</h2>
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
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operasi = $_POST['operasi'];
            $hasil = 0;

            switch ($operasi) {
                case "tambah":
                    $hasil = $angka1 + $angka2;
                    break;
                case "kurang":
                    $hasil = $angka1 - $angka2;
                    break;
                case "kali":
                    $hasil = $angka1 * $angka2;
                    break;
                case "bagi":
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                    } else {
                        $hasil = "Error: Bagi 0!";
                    }
                    break;
                default:
                    $hasil = "Operasi tidak dikenal!";
            }

            echo "<h3>Hasil: $hasil</h3>";
        }
        ?>
    </div>
</body>
</html>
