<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Eval PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            text-align: center;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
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
        <h2>Kalkulator Eval</h2>
        <form method="post">
            <input type="text" name="ekspresi" placeholder="Contoh: (10+5)*2" required>
            <br>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $ekspresi = $_POST['ekspresi'];

            // Validasi sederhana: hanya angka, + - * / . dan kurung
            if (preg_match('#^[0-9+\-*/(). ]+$#', $ekspresi)) {
                eval("\$hasil = $ekspresi;");
                echo "<h3>Hasil: $hasil</h3>";
            } else {
                echo "<h3 style='color:red;'>Error: Ekspresi tidak valid!</h3>";
            }
        }
        ?>
    </div>
</body>
</html>
