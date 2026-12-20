<?php

	ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
include_once('chklogin.php');     
//header("Content-Type: application/json;charset=utf-8");   
$usr_id = $_REQUEST['usr_id']; 
$usr_name = $_REQUEST['usr_name']; 
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and sno !='$usr_id' and (level='user' or level='admin_right' or level='admin') ";
$result=  mysqli_query($db, $sql);
while($row = mysqli_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['display_username'];
        $department=$row['department'];
        echo '<li onclick="selectMeForchat(\''.$rollno."','$name','".$usr_id."','".$usr_name.'\')" class="list-group-item">
            <b>'.$name.'</b> <a class="pull-right">'.$department.'</a>
          </li>';
}
$sql="SELECT * FROM `customer` WHERE company_id ='".$_SESSION['company_id']."' order by `name` ";
$result=  mysqli_query($db, $sql);
while($row = mysqli_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];
        echo '<li onclick="selectMeForchatcus(\''.$rollno."','".$usr_id.'\')" class="list-group-item">
            <b>'.$name.'</b> <a class="pull-right">Customer</a>
          </li>';
}

   

