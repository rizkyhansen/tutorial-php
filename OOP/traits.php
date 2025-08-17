<?php 
trait pesan{
    public function tampilpesan(){
        echo "ini adalah pesan dari turunan";
    }

    public function lapar(){
        echo "ya makan";
    }
}
class A{
    use pesan;
}
$a = new A();
$a->tampilpesan();
echo "<br>";
$a->lapar();


?>