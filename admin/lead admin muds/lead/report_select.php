<?php 
//$location = $_POST['select_report'];
//header("Location: $location");
?>

 <?php     include_once('chklogin.php');
     include_once('../menu/check_free_ac.php');
//     echo $ac_type;
           if(($ac_type =='free')){ $location="analy_rpts.php?p=1";
             		  
           }else{ $location = $_POST['select_report']; } 
//echo $location;
header("Location: $location");
?>