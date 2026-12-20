<?php 

require_once('../config.php');
$q = $_REQUEST['q'];

   
    
	$manager='<option value="">Select ATL</option>';
  
	 $qry_level4="select * from team_management where reporting_manager = '$q'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
    while($row_level4=mysql_fetch_array($rs_level4))
	{
		 
	 $manager .= '<option value="'.$row_level4['user_sno'].'">'
              . display_usernamebyuserid($row_level4['userid'])
              . ' ('.$row_level4['userid'].')'
              . '</option>';
	}
	

	
	
	echo $manager;
	

?>



