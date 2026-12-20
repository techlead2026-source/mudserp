<?php
session_start();
//print_r($_SESSION);
if(!isset($_SESSION['name'])){
    print("Not logged in");
}
else {
    print($_SESSION['name']);
}


?>

