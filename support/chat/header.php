<!-- page created by Deepak Jangir on 31-Aug-2015-->
<?php 
if($_SERVER['HTTP_HOST']=='edu.usmerp.com' || $_SERVER['HTTP_HOST']=='www.edu.usmerp.com')
{ ?>
<img src="images/company-logo.jpg" style="width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;">
<?php }
else{
    require_once('./config.php');
    
     $check = mysql_query("SELECT company_id FROM user_support WHERE url like '".$_SERVER['HTTP_HOST']."'");
 $cnt=  mysql_num_rows($check);
 if ($cnt>0)
 {
     $row=  mysql_fetch_assoc($check);
     $filename=$_SERVER['DOCUMENT_ROOT'].'/images/logo'.$row['company_id'].'.jpg';
	//echo $filename;
     if (file_exists($filename))
     {
      echo '<img src="./images/logo'.$row['company_id'].'.jpg" style="width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;">';
     }
     else
     {
		$title=$_SERVER['HTTP_HOST'];
		if(strlen($title)<=20)
	{
         echo "<div style='width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;'><h1>".$_SERVER['HTTP_HOST']."</h1></div>"; 
 	}
	else
	{
		echo "<div style='width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;'><h1 style='font-size:22px;'>".$_SERVER['HTTP_HOST']."</h1></div>"; 

	}        
     }
 }
    else
    {
		$title=$_SERVER['HTTP_HOST'];
		if(strlen($title)<=20)
	{
   echo "<div style='width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;'><h1>".$_SERVER['HTTP_HOST']."</h1></div>"; 
    	}
	else
	{
		echo "<div style='width:250px; height: 70px; float:left; margin:auto 20px auto 38px; margin-right:70px;'><h1 style='font-size:22px;'>".$_SERVER['HTTP_HOST']."</h1></div>"; 

	}  


	}
}
?>
<img src="images/macrodel-logo.jpg" style="width:250px; float:right; margin:auto 20px auto 38px; margin-right:70px;">
<h1 style="font-family:aparajita;  font-size:30px; color:#1616dc; margin-bottom:20px;"><marquee style="width:40%;"></marquee></h1>