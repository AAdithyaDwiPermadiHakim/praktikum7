<!DOCTYPE html>
<html>
<head>
    <title>Informasi Kontak</title>
</head>
<body>
    <h2>Informasi Kontak</h2>

    <?php
    
    $kontak = array(
        "Nama" => "Andi Pratama",
        "Email" => "andi.pratama@example.com",
        "Telepon" => "081234567890",
        "Alamat" => "Jl. Merdeka No. 45, Jakarta"
    );

    echo "Nama: " . $kontak["Nama"] . "<br>";
    echo "Email: " . $kontak["Email"] . "<br>";
    echo "Telepon: " . $kontak["Telepon"] . "<br>";
    echo "Alamat: " . $kontak["Alamat"] . "<br>";
    ?>
</body>
</html>
