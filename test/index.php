<?php
    class mobil{
        public $warna;
        public function jalan(){
            echo 'berjalan';
        }
    }

    class motor{
        public function __construct()
        {
            echo "yamaha 150cc";
        }

        public function __destruct()
        {
            echo "honda 150cc";
        }
    }

    abstract class Hewan{
        abstract public function bersuara(); //ketika abstract digunakan pada method mmaka turunannya wajib menggunakan function yang sama kepada parrentsnya
    }
    class kucing extends Hewan{
        public function bersuara() //contohnya seperti ini digunakan kepada parentsnya
        {
            echo "miaw";
        }
    }

    class databases {
        protected $nilai = 90;
        
    }

    class data extends databases{
        public function nilai (){
            echo $this->nilai;
        }
    }

    $data = new data();
    echo $data->nilai();

    $kucing= new kucing();
    echo $kucing->bersuara();
    $motor = new motor();
    echo "<br>";
    $mobil = new mobil();
    $mobil->warna = "pink";
    echo $mobil->warna;
    echo "<br>";
    $mobil->jalan();



?>