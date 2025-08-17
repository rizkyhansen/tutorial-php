<?php

// sebelum menggunakan methods abstract pada method
// abstract class Hewan{
//     public function bersuara(){
//         return "suara hewan";
//     } 

// }

// class Kucing extends Hewan{

// }

abstract class Hewan{
    abstract public function bersuara(); //ketika abstract digunakan pada method mmaka turunannya wajib menggunakan function yang sama kepada parrentsnya
}
class kucing extends Hewan{
    public function bersuara() //contohnya seperti ini digunakan kepada parentsnya
    {
        echo "miaw";
    }
}
    $kucing= new kucing();
    echo $kucing->bersuara();

?>