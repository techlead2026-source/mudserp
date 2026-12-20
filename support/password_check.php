<?php

/********************************
						* Start : Change Password
						********************************/
						
						
						include_once('chklogin.php');
						$qry_com="select password FROM customer WHERE email ='".$_SESSION['user_id']."' and company='".$_SESSION['company']."' " ;
						$result = mysql_query($qry_com,$db);
						
						$row = mysql_fetch_array($result);
						if($row['password'] == $_GET['q'] )
						{
						
						echo 1 ;
						}
						else
						{
						 echo "";
						}
						
						
						/********************************
						* End : Change Password
						********************************/


?>
