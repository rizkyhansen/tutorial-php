<?php 

//membuat array
//cara1
$buah = ["apel", "pisang", "alpukat", "melon"];
echo "<br>";
//disebutnya sebagai multidimensional array
$buah2 = [
            ["nama" => "apel",
            "harga" => 25000],
            ["nama" => "pisang",
            "harga" => 15000],
            ["nama" => "jeruk",
            "harga" => 45000],
            ["nama" => "melon",
            "harga" => 10000],
        ];

    echo $buah2[0]["harga"];
// print_r($buah);
// echo "<br>";

//cara2
$sayur = array("kol","tauge","wortel","daun");
// print_r($sayur);

// echo $buah[0];
// echo $sayur[2];

//array assosiatif
$umur = [
    "rizky" => 21,
    "anto" => 24,
    "udin" => 42
];

// print_r($umur);

    //kapan kita butuh array assosiatif
    echo "<br>";

    //built in function dalam array
    $angka = [4,2,3,1];
    sort($angka);
    echo json_encode($angka, JSON_PRETTY_PRINT);
    echo "<br>";

    // menggabungkan array
    $hobi = ["berenang", "jalan kaki", "olahraga"];
    $hobi2 = ["memancing", "basket", "membaca"];
    $hobbies = array_merge($hobi, $hobi2);
    echo json_encode($hobbies, JSON_PRETTY_PRINT);
    echo "<br>";
    //mengecek element didalam array
    if(in_array("coklat", $hobbies)){
        echo "berenang merupakan hobi anda";
    }else
        echo "bukan merupakan hobi anda";

    foreach ($hobbies as $hobi){
        if(in_array($hobi, $hobbies)){
            echo "<br> $hobi merupakan hobi anda <br> ";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    <ul>
        <?php foreach ($buah as $item): ?>
            <li><?php echo $item; ?></li>
        <?php endforeach; ?>
        <!-- looping array lebih gampang karena terdapat key nya -->
        <!-- untuk data yang kompleks  -->
        <?php foreach ($buah2 as $item): ?>
            <li> nama buah : <?php echo $item["nama"]; ?></li>
            <li> harga buah : <?php echo $item["harga"]; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>