<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
	  
	  $protransv="delete from support_news where news_id='".$_GET['id']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
	  
	  $salestransv="delete from support_news_update where news_id='".$_GET['id']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

    print'<script>alert ("Deleted Successfully");</script>'; 
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/News Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'index.php?p=1'</script>"; 


	 
	 ?>
<html lang="en">
  <head>
  
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
    
  </body>
</html>
<?php
}
	 ?>
