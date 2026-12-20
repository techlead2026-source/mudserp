<?php
session_start();
if(!isset($_SESSION['name']))
    print("Not logged in");
else 
    print($_SESSION['name']);


?>

