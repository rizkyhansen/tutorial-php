<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
    //if
    $nilai = 85;

    if($nilai > 65){
        echo 'Grade A';
    }

    /*
        jika nilai >= 90 grade A
        nilai b >= 75 grade b
        selain itu grade C
    */
    
    //if else
    if($nilai > 95){
        echo "<h1>grade a</h1>";
    } else if ($nilai > 75){
        echo "<h1>grade b</h1>";
    } else if ($nilai > 55) {
        echo "<h1>grade c</h1>";
    } else {
        echo "<h1>grade d</h1>";
    }

    //ALTERNATIF IF ELSE ada di bawah
    
    //if elseif

    //switch
    $warna = "merah";
    switch($warna){
        case "merah";
            echo "Warna favorit anda adalah " . $warna;
            break; /*kata break disini untuk mengstop sama apa yang kita mau
            jika tidak ada maka akan seperti looping dia mnencari terus*/
        case "hijau";
            echo "Warna favorit anda adalah " . $warna;
            break;    
        case "biru";
            echo "Warna favorit anda adalah " . $warna;
            break;
        default :
            echo "tidak diketahui warna favorite anda";
    }

?>
<!-- <div>
    <?php if($nilai > 90): ?>
        <h1 style="color: red;">Grade A</h1>
    <?php elseif($nilai >= 75) :?>
        <h1 style="color: blue">Grade B</h1>
    <?php else: ?>
        <h1 style="color: blue">Grade C</h1>
        <?php endif; ?>
    </div> -->
</body>
</html>