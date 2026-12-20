<?php
session_start();
if(!isset($_SESSION['rollno']))
    print("Not logged in");
else 
    print($_SESSION['rollno']);


?>

