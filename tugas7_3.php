<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2 {
            color: #222;
        }
        input[type="number"] {
            margin-bottom: 10px;
            width: 200px;
            padding: 5px;
        }
        input[type="submit"] {
            padding: 5px 10px;
            margin-right: 5px;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Kalkulator Sederhana</h2>
<form method="post">
    Bilangan 1: <br>
    <input type="number" name="bil1" required><br>
    Bilangan 2: <br>
    <input type="number" name="bil2" required><br><br>

    <input type="submit" name="tambah" value="Penjumlahan">
    <input type="submit" name="kurang" value="Pengurangan">
    <input type="submit" name="kali" value="Perkalian">
    <input type="submit" name="bagi" value="Pembagian">
</form>

<div class="result">
<?php

function tambah($a, $b) {
    return $a + $b;
}
function kurang($a, $b) {
    return $a - $b;
}
function kali($a, $b) {
    return $a * $b;
}
function bagi($a, $b) {
    if ($b == 0) {
        return "Tidak bisa dibagi dengan nol!";
    }
    return $a / $b;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bil1 = $_POST['bil1'];
    $bil2 = $_POST['bil2'];

    echo "Hasil perhitungan: ";

    if (isset($_POST['tambah'])) {
        echo tambah($bil1, $bil2);
    } elseif (isset($_POST['kurang'])) {
        echo kurang($bil1, $bil2);
    } elseif (isset($_POST['kali'])) {
        echo kali($bil1, $bil2);
    } elseif (isset($_POST['bagi'])) {
        echo bagi($bil1, $bil2);
    }
}
?>
</div>

</body>
</html>
