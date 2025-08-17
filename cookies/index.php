<?php
    setcookie("user_id","e902osa209if",time() + (86400 * 30),"/");
    setcookie("username","12asfihasidhau",time() + (86400 * 30),"/");
    if(isset($_COOKIE['user_id'])){
        echo $_COOKIE['user_id'];
    } else
        echo "cookie tidak ditemukan";
    
    setcookie("username","12asfihasidhau",time() - (86400 * 30),"/");
?>