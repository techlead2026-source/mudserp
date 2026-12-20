<div style="background-color:#004480;">
<?php 
if($_SERVER['HTTP_HOST']=='usmerp.com')
{ ?>
<img src="../images/macrodel-logo.png" style="width:200px; float:left; margin:15px; margin-right:20px;">
<?php }
else{
   $check = mysql_query("SELECT sno,heading FROM partners WHERE url like '".$_SERVER['HTTP_HOST']."'");
 $cnt=  mysql_num_rows($check);
 if ($cnt>0)
 {
     $row=  mysql_fetch_assoc($check);
     $filename=$_SERVER['DOCUMENT_ROOT'].'/management/images/logo'.$row['sno'].'.jpg';
     if (file_exists($filename))
     {
      echo '<img src="../images/logo'.$row['sno'].'.png" style="width:260px; height: 70px; float:left; margin:8px; margin-right:40px;">';
     }
     else
     {
		$title=$_SERVER['HTTP_HOST'];
		if(strlen($title)<=20)
	{
         echo "<div style='width:260px; height: 70px; float:left; margin:8px; margin-right:40px;'><h1>".$_SERVER['HTTP_HOST']."</h1></div>"; 
 	}
	else
	{
		echo "<div style='width:260px; height: 70px; float:left; margin:8px; margin-right:40px;'><h1 style='font-size:22px;'>".$_SERVER['HTTP_HOST']."</h1></div>"; 

	}        
     }
 }
    else
    {
		$title=$_SERVER['HTTP_HOST'];
		if(strlen($title)<=20)
	{
   echo "<div style='width:260px; height: 70px; float:left; margin:8px; margin-right:40px;'><h1>".$_SERVER['HTTP_HOST']."</h1></div>"; 
    	}
	else
	{
		echo "<div style='width:260px; height: 70px; float:left; margin:8px; margin-right:40px;'><h1 style='font-size:22px;'>".$_SERVER['HTTP_HOST']."</h1></div>"; 

	}  
}
}
?>
<div style="float:right; margin:10px 60px;">
<?php
echo "<b>".$_COOKIE['company']."(".$_COOKIE['user_id'].") | <a href='index.php' class='fa fa-home'> Main Dashboard</a> | <a href='edit_profile.php' class='fa fa-pencil-square-o'> Update Profile</a> | <a href='logout.php' class='fa fa-power-off'> Log Out</a></b>";

?>
</div>
</div>