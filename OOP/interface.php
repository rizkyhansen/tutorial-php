<?php 

    interface kendaraan{
        public function bergerak();
    }

    class mobil implements kendaraan{
        public function bergerak(){
            echo "mobil berjalan";
        }
    }

    $avanza = new mobil();
    $avanza->bergerak();


?>