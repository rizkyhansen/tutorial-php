<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$_SESSION["username"] = "rizky hansen";
$_SESSION["age"] = 25;

if(isset($_SESSION["username"])){
    echo $_SESSION["username"];
} else {
    echo "session tidak di temukan";
}

if(isset($_SESSION["age"])){
    echo $_SESSION["age"];
} else {
    echo "session tidak di temukan";
}
// unset($_SESSION["username"]); // hanya cuman 1 session aja
// echo ($_SESSION["username"]);
//cara menghapus semua session
session_destroy();
$_SESSION =[];
//session itu lebih bagus dari pada cookie, dia hanya akan menjalankan dengan satu sesi aja, ketika browser sudah ditutup session tersebut akan terhapus, session juga bisa di hapus dengan cara di unset
?>