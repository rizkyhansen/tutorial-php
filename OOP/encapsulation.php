<?php 
class Produk{
    public $nama; //bisa diakses dari dalam class maupun luar class
    protected $harga; //berfungsi saat class dan subclassnya aja, diluar dari class ga akan bisa
    private $stok; //ini hanya berfungsi saat di class produk aja, ga akan bisa diakses dari luar ataupun anakannya atau inherintace

    //method
    public function setStok($stok){
        $this->stok = $stok;
    }

    public function getStok(){
        return $this->stok;
    }
}
    $produkSaya = new Produk();
    $produkSaya->nama = "laptop";

    echo $produkSaya->nama;

    $produkSaya->setStok(20000);
    // $produkSaya->getStok();
    // $produkSaya->harga = 200000;
    echo $produkSaya->getStok();


?>