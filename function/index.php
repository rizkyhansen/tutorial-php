<?php
    // cara membuat function

    function salam(){
        echo "Halo selamat datang! <br>";
    }

    salam(); //cara memanggil function

    // function penjumlahan dengan parameter
    function penjumlahan ($a, $b){ //$a dan $b disebutnya parameter atau yang kita perlu definisikan
        $hasil = $a + $b;
        echo $hasil . "<br>" ;
    }

    penjumlahan(4,5); // angka yang di isi disebutnya argumen

    // function yang mengembalikan nilai return
    function luaspersegi($sisi){
        return $sisi * $sisi;
    }

    $luas = luaspersegi(99);
    echo $luas;

?>