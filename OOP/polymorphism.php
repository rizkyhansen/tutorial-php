<?php 
class Hewan{
    public function bersuara(){
        return "suara hewan";
    } 

}

class Kucing extends Hewan{
    public function bersuara()
    {
        return "suara hewani";
    }
}
    $hewan = new Hewan();
    $kucing = new Kucing();
    echo $hewan->bersuara();
    echo "<br>";
    echo $kucing->bersuara();

?>