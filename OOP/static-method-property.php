<?php 

class kalkulator{
    public static function tambah($a,$b){
        return $a + $b;
    }
}

// $kalku = new kalkulator();
// echo $kalku->tambah(4,6);

echo kalkulator::tambah(2,5);
?>