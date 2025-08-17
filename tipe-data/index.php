<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipe data</title>
</head>
<body>
    <?php
        $salam = "hello there";
        $boolean = true;
        $num = 123;
        $float = 3.14;
        $arr = ["rizky","hansen","rudolf",3,2];
        $var = null;
    ?>
    <h1><?php echo $var; ?></h1>
    <h1><?php echo gettype($var) ?></h1>
    <h1><?php var_dump($float); "<br>" ?></h1>
    <h1><?php echo is_null($var)?></h1>
</body>
</html>