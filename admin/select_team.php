<?php 

require_once('../config.php');
$q = $_REQUEST['q'];

    $selected = $_GET['selected'];
    
	$manager='<option value="">Select Reporting Manager</option>';
    if(1==1)
	{
	 $qry_level4="select sno,userid,display_username from user where LOWER(user_status) ='active' and company_id ='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
    while($row_level4=mysql_fetch_array($rs_level4))
	{
		$sel = ($row_level4['user_sno'] == $selected) ? 'selected' : '';
		$manager .= '<option value="'.$row_level4['sno'].'" '.$sel.'>'
              . $row_level4['display_username']
              . ' ('.$row_level4['userid'].')'
              . '</option>';
	} 
	}
	
	
	// elseif($q==3)
	// {
	// $qry_level3="select user_sno,userid from team_management where user_level = '3'";
    // $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
    // while($row_level3=mysql_fetch_array($rs_level3))
	// {
		 // $sel = ($row_level3['user_sno'] == $selected) ? 'selected' : '';
	// $manager .= '<option value="'.$row_level3['user_sno'].'" '.$sel.'>'
              // . display_usernamebyuserid($row_level3['userid'])
              // . ' ('.$row_level3['userid'].')'
              // . '</option>';
	// }
	// }
	// elseif($q==2)
	// {
	// $qry_level2="select user_sno,userid from team_management where user_level = '2'";
    // $rs_level2=mysql_query($qry_level2) or die(mysql_error($db));
    // while($row_level2=mysql_fetch_array($rs_level2))
	// {
		// $sel = ($row_level2['user_sno'] == $selected) ? 'selected' : '';
	// $manager .= '<option value="'.$row_level2['user_sno'].'" '.$sel.'>'
          // . display_usernamebyuserid($row_level2['userid'])
          // . ' (' . $row_level2['userid'] . ')'
          // . '</option>';
	// }
	// }
	
	echo $manager;
	

?>



