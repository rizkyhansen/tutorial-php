<?php 
//hash password dengan bycrpt
$password = 'mypassword123';
$hash_password = password_hash($password, PASSWORD_BCRYPT);
echo $hash_password;

if (password_verify('mypassword123s',$hash_password)){
    echo "ya betul";

}else{
    echo "salahj";
}
?>