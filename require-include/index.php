<?php 
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    echo "content <br>";

    // include
    // include 'footerssasdasda.php';

    // require
    // require 'fosoter.php';
    require 'footer.php';

    /*perbedaanya adalah saat error
        jika error nya include programnya akan berlanjut
        jika error nya require program dibawahnya tidak akan dilanjutin atau hanya sampai awal program saja
    */
    echo "<br> setelah content";
    // phpinfo();
?>
