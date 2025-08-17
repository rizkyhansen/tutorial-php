<?php 

$a = true;
$b = false;
$c = true;
function cek($expr){
    return $expr ? 'benar' : 'salah';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator logika</title>
</head>
<body>
    <ul>
        <li>$a = benar</li>
        <li>$b = salah</li>
        <li>$a && $b = <?php echo cek($a && $b); ?></li>
        <li>$a && $b = <?php echo cek($a || $b); ?></li>
        <li>$a xor $c = <?php echo cek($a xor $c); ?></li>
        <li> !$b = <?php echo cek(!$b); ?></li>
        <li> !$a = <?php echo cek(!$a); ?></li>
    </ul>
</body>
</html>