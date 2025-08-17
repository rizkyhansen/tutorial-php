<?php 
//definisi class
class Mobil{
    //membuat property
    public $warna;

    //method
    public function drive(){
        echo "Mobil di jalankan";
    } 
}

    // membuat object dari class mobil
    $mobilSaya = new Mobil();
    $mobilSaya->warna = "orange";
    echo $mobilSaya->warna;
    $mobilSaya->drive();


?>