<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        //string concatenation

        //cara pertama
        $namaDepan = "rizky";
        $namaBelakang = "hansen";
        $namaPanjang = $namaDepan . " " . $namaBelakang;

        //cara kedua
        $namaDepan1 = "adinda";
        $namaBelakang1 = "fairuz";
        $namaPanjang1 = "$namaDepan1 $namaBelakang1";

        //pencarian string
        $kalimat = "ini php adalah bahasa pemrograman php";
        $posisi = strpos($kalimat, "php"); //posisi awal
        $posisiAkhir = strrpos($kalimat,"php");

        //fungsi lain string

        //replace
        $newKalimat = str_replace("php", "javascript", $kalimat);

        //panjang string
        $panjangKalimat = strlen($kalimat);

        //uppercase
        $upperKalimat = strtoupper($kalimat);

        //lowercase
        $lowerKalimat = strtolower($kalimat);

        //substr
        $subKalimat = substr($kalimat, 0, 2);

    ?>
    <h1> <?= $namaPanjang; ?></h1>
    <h1> <?= $namaPanjang1; ?></h1>
    <h1> <?= $posisi; ?></h1>
    <h1> <?= $posisiAkhir; ?></h1>
    <h1> <?= $newKalimat; ?></h1>
    <h1> <?= $panjangKalimat; ?></h1>
    <h1> <?= $upperKalimat; ?></h1>
    <h1> <?= $lowerKalimat; ?></h1>
    <h1> <?= $subKalimat; ?></h1>
</body>
</html>