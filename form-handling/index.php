<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form handling in php</title>
</head>
<body>
    <h1>POST</h1>
    <form style="display:flex; flex-direction:column; gap:5px;", action="index.php" method="POST">
        <div>
            <label for="nama">Nama :</label>
            <input type="text" name="nama" id="nama">
        </div>
        <div>
            <label for="email">email :</label>
            <input type="email" name="email" id="email">
        </div>
        <input style="width:200px;" type="submit" value="kirim">
    </form>
    <!-- <h1>POST</h1>
    <form action="datas.php" method="post">
        <div>
            <label for="nama">Nama :</label>
            <input type="text" name="nama" id="nama">
        </div>
        <div>
            <label for="email">email :</label>
            <input type="email" name="email" id="email">
        </div>
        <input type="submit" value="kirim">
    </form> -->
</body>
</html>

<?php 
    // tanpa validasi
    // echo $_POST["nama"] . "<br>";
    // echo $_POST["email"];

    // validasi dengan empty memeriksa apakah variabel ada dan nilainya dianggap kosong seperti 0, null, " ", false, array kosong
    // if(empty($_POST["nama"])){
    //     echo "nama harus di isi" ."<br>";
    // } else
    //     echo $_POST["nama"] ."<br>";
    // if(empty($_POST["email"])){
    //     echo "email harus di isi" ."<br>";
    // } else
    //     echo $_POST["email"] ."<br>";

    //validasi dengan isset memeriksa apakah variabel ada dan tidak bernilai null
    // if(isset($_POST["nama"])){
    //     echo "nama harus di isi" ."<br>";
    // } else
    //     echo $_POST["nama"] ."<br>";
    // if(!isset($_POST["email"])){
    //     echo "email harus di isi" ."<br>";
    // } else
    //     echo $_POST["email"] ."<br>";

    //validasi email dengan filter validate email

    // if(empty($_POST["nama"])){
    //     echo "nama harus di isi" ."<br>";
    // } else
    //     echo $_POST["nama"] ."<br>";

    // if(empty($_POST["email"])){
    //     echo "email harus di isi" ."<br>";
    // } elseif (!filter_var($_POST["email"],FILTER_VALIDATE_EMAIL)){
    //     echo "email tidak valid";
    // } else {
    //     echo $_POST["email"] ."<br>";
    // }

    //htmlspecialchars()
    if(empty($_POST["nama"])){
        echo "nama harus di isi <br>";
    } else
        echo htmlspecialchars($_POST["nama"] ) . "<br>";

    if(empty($_POST["email"])){
        echo "email harus di isi <br>";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
        echo "email tidak valid";
    } else {
        echo htmlspecialchars($_POST["email"] ) . "<br>";
    }
?>

<!-- <script>alert('anda telah diretas');</script> -->