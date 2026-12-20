<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{

  // print_r($_POST);

  // die;
     
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Edit Custom Status Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
	  
	// if (isset($_POST['submit']))
 //    { 
       
        // die;/
        $query ="INSERT INTO stage_timer_master (stage_from,stage_to,day,remarks,company) VALUES ('".$_POST['stage_from']."', '".$_POST['stage_to']."','".$_POST['day']."','".$_POST['remarks']."','".$_SESSION['company']."')";
          $rstran = mysql_query($query, $db) or die (mysql_error($db));
        // }

          // print_r($query);
          // die;

        print'<script>alert ("Script Successfully");</script>';  
        print'<script>window.location="stage_timer_master.php?p=1";</script>';
    // }

}

