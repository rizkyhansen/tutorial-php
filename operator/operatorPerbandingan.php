<?php 
$a = 10;
$b = 5;
$c = '5';

function cek($expr){
    return $expr ? 'benar' : 'salah';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Perbandingan</title>
</head>
<body>
    <p> a = 10, b = 5, c = '5' </p>
    <ul>
        <li>operator sama dengan a == b | <?= cek($a == $b) ?> </li>
        <li>operator sama dengan a == b | <?php var_dump($a == $b) ?> </li>
        <li>operator sama dengan a != b | <?= cek($a != $b); ?> </li>
        <li>operator sama dengan a === b | <?= cek($a === $b); ?> </li>
        <li>operator sama dengan a !== c | <?= cek($a !== $c); ?> </li>
        <li>operator sama dengan a > b | <?= cek($a > $b); ?> </li>
        <li>operator sama dengan a < b | <?= cek($a < $b); ?> </li>
        <li>operator sama dengan a >= b | <?= cek($a >= $b); ?> </li>
        <li>operator sama dengan a <= b | <?= cek($a <= $b); ?> </li>
    </ul>
</body>
</html>