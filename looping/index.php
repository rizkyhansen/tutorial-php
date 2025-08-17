<!-- <?php 
    //looping

    //1. while loop

    $i = 1;
    echo "while loop <br>";
    while($i <= 5){
        echo "nomor : $i <br>";
        $i++;
    }

    //2. do while loop
    echo "<br> do while loop <br>";
    //mengekseuksi setidaknya 1 kali setelah itu tidak di eksekusi lagi
    $j = 11;
    do {
        echo "Nomor : $j <br>";
        $j++;
    } while ($j <= 10);

    //3. for loop
    echo "<br> for loop <br>";
    for($k = 1; $k < 10; $k++){
        echo "Nomor : $k <br>";
    }

    // break and continue
    // continue
    echo "<br> continue <br>";
    for($l = 1; $l < 10; $l++){
        if($l == 4){
            continue;
        }
        echo "<br> nomor = $l";
    }
    echo "<br> break <br>";
    for($m = 1; $m < 5; $m++){
        if($m == 4){
            break;
        }
        echo "<br> nomor = $m <br>";
    }

    echo "<br> break & continue <br>";
    for($m = 1; $m <= 10; $m++){
        if($m == 2){
            continue;
        }else if($m == 9){
            break;
        }
        echo "<br> nomor = $m <br>";
    }
    // break
    echo "<br>";
    $arr = ["anggur","apel","melon","pisang"];
    foreach($arr as $buah){
    echo "buah : $buah <br> ";
    }
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alternatif syntax</title>
</head>
<body>
   <ul>
        <!-- <?php     
            $arr = ["anggur","apel","melon","pisang"];
                foreach($arr as $buah){
                    echo "<li>buah : $buah <br> </li>";
            }
        ?> -->

        <?php foreach($arr as $buah): ?>
            <li style="color: blue;">buah : <?= $buah ?></li>    
        <?php endforeach;?>
   </ul>
</body>
</html>