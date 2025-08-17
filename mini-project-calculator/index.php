<?php 

    $result = "";
    if(isset($_POST["calculate"])){
        $num1 = htmlspecialchars($_POST["num1"]);
        $num2 = htmlspecialchars($_POST["num2"]);
        $operator = $_POST["operator"];
        
        //validasi
        if(is_numeric($num1) && is_numeric($num2)){
            switch ($operator){
                case "add":
                    $result = $num1 + $num2;
                    break;
                case "substract":
                    $result = $num1 - $num2;
                    break;
                case "multiply":
                    $result = $num1 * $num2;
                    break;
                case "divide":
                    // if($num2 != 0){
                    //     $result = $num1 / $num2;
                    //     break;
                    // }else{
                    //     $result = "error : pembagian dengan nol tidak ada";
                    // }
                    //ternary expression
                    $num2 !=0 ? $result = $num1 / $num2 : $result = "error : pembagian dengan nol tidak ada";
                    break;

            }
        } else{
            $result = "bukan angka yang dimasukkan";
        }

    };
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="class-container">
        <h1>Kalkulator</h1>
        <form action="index.php" method="post" class="calculator-form">
            <input type="text" name="num1" id="num1" placeholder="Angka ke 1" value="<?php echo isset($_POST["num1"]) ? $_POST["num1"] : "" ?>">
            <input type="text" name="num2" id="num2" placeholder="Angka ke 1" value="<?php echo isset($_POST["num2"]) ? $_POST["num2"] : "" ?>">
            <select name="operator" class="operator" id="operator">
                <option <?= isset($_POST['operator']) && $_POST['operator'] == 'add' ? "selected" : "" ?>value="add">tambah</option>
                <option <?= isset($_POST['operator']) && $_POST['operator'] == 'subtract' ? "selected" : "" ?> value="subtract">kurang</option>
                <option <?= isset($_POST['operator']) && $_POST['operator'] == 'multiply' ? "selected" : "" ?> value="multiply">kali</option>
                <option <?= isset($_POST['operator']) && $_POST['operator'] == 'divide' ? "selected" : "" ?> value="divide">bagi</option>
            </select>
            <button type="submit" name="calculate" class="calc-btn">hitung</button>
        </form>
        <div class="result">Result : <?php echo htmlspecialchars($result); ?> </div>
    </div>
</body>
</html>