<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Variabel Global</title>
</head>
<body>
    <form action="<?= $_SERVER['PHP_SELF'];?>" method="POST">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama">
    </form>
</body>
</html>

<?php 
// $test = $_SERVER['PHP_SELF'];
// echo $test;

// foreach ($_SERVER as $key => $item){
//     echo "<br> $key : $item";
// }
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        echo $_POST["nama"];    
    }else{
        echo "bukan method post";
    }
?>