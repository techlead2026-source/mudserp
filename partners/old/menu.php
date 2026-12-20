	<?php
	//require_once('./config.php');
	
	$myqry = "select * from partners where partner_id='".$_COOKIE['user_id']."'";
	$rs = mysql_query($myqry,$db);
	while($row = mysql_fetch_array($rs))
	{
	$avail_lic=$row['licence_no'];
	$used_lic=$row['used_lic'];
	
	$avail_user=$row['user_no'];
	$used_user=$row['used_user'];
	}
	?>
	
	<div style="margin-top:55px; margin-left:800px;">
	<table>
	<tr>
	<td>Available Company Licenses:</td><td><?php if(isset($avail_lic)){echo $avail_lic;} ?></td><td style="width:20px;"></td><td>Used Company Licenses:</td><td><?php if(isset($used_lic)){echo $used_lic;} ?></td>
	</tr>
	<tr>
	<td>Available User License:</td><td><?php if(isset($avail_user)){echo $avail_user;} ?></td><td></td><td>User Licenses Credited:</td><td><?php if(isset($used_user)){echo $used_user;}  ?></td>
	</tr>
	</table>
		
	</div>
    
  

