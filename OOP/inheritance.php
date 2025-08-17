<?php 

class Hewan{
    protected $nama;

    public function setNama($nama){
        $this->nama = $nama;
    }

    public function getNama(){
        return $this->nama;
    }
}

    class Anjing extends Hewan{
        public function bersuara(){
            // echo $this->nama;
            echo "guk guk";
        }
    }

    $anjing = new Anjing();
    $anjing->setNama('buldog');
    echo $anjing->getNama();
    echo $anjing->bersuara();


?>