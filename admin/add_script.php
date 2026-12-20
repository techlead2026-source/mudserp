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
		
		$_POST['script_name'] = str_replace("'", "", $_POST['script_name']);
		
		
        $query ="INSERT INTO script_master (script_name,registered_address,script_code,price_base,rta_name,rta_contact,rta_email,rta_address,rta_pin_code,company) VALUES ('".$_POST['script_name']."', '".$_POST['registered_address']."','".$_POST['script_code']."','".$_POST['price_base']."','".$_POST['rta_name']."','".$_POST['rta_contact']."','".$_POST['rta_email']."','".$_POST['rta_address']."','".$_POST['rta_pin_code']."','".$_SESSION['company']."')";
          $rstran = mysql_query($query, $db) or die (mysql_error($db));
        // }

          // print_r($query);
          // die;

        print'<script>alert ("Script Successfully");</script>';  
        print'<script>window.location="script_master.php?p=1";</script>';
    // }

}

