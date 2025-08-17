<?php 

// $error = "code ini akan tetap berjalan";

//notice error
// $num = 5;
// echo $number;
// echo $error;

//warning error
// include('script.js');
// echo $error;

//fatal error
// fungsitidakada();
// echo $error;

function divide($penyebut, $pembagian){
    if ($pembagian == 0){
        throw new Exception("pembagian dengan 0 tidak di perbolehkan");
    }
    return $penyebut / $pembagian;
}

try{
    echo divide(10,5);
} catch(Exception $e){
    echo "Pengecualian ditangkap : ", $e->getMessage();
} finally {
    echo "<br> Blok finally ini selalu running, mau ada blok yang error atau engga";
} // finaly mau ada blok yang error dia akan tetap berjalan

// echo divide(10,0);
// echo "eksekusi kode lainnya"; //ini tidak akan di prosess ada cara lainnya yaitu menggunakan try and catch