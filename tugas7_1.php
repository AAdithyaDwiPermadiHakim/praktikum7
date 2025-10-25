<!DOCTYPE html>
<html>
<head>
    <title>Hitung Jumlah Karakter</title>
</head>
<body>
    <h2>Hitung Jumlah Karakter dalam String</h2>

    <form method="POST" action="">
        Masukkan teks: <input type="text" name="teks" required>
        <br><br>
        <input type="submit" value="Hitung">
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $teks = $_POST['teks'];
        $jumlah_karakter = strlen($teks);

        echo "<h3>Hasil:</h3>";
        echo "Teks yang dimasukkan: <b>$teks</b><br>";
        echo "Jumlah karakter: <b>$jumlah_karakter</b>";
    }
    ?>
</body>
</html>
