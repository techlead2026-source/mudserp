<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		$myqry = "select * from user where r_type='".$_COOKIE['user_id']."'";
		$rs = mysql_query($myqry,$db);
		$userid = '';
		while($row = mysql_fetch_array($rs))
		{
		$userid .= '<option>'.$row['userid'].'</option>';
		}
		
		
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	
	

        <div class="container">
		
		
		
		<div class="container" style="padding-left:0px;border:0px;margin:0px;padding:0px;">
<?php include_once('menu3.php'); ?>
<!--<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="list_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>List Company</b></span></a>&nbsp;&nbsp
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Company License</b></span></a>
<a href="view_users.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>User License</b></span></a>
<a href="in_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>License In Trans</b></span></a>
<a href="out_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License Out Trans</b></span></a>

</div>-->

</div>
		 
		<div class="row centered-form" style="min-height:420px;">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:0px; padding-top:20px; min-height:60px;">
		
		</div>
		<div class="btn-group btn-breadcrumb" style="margin:5px 0px;">
            <a href="index.php" class="btn btn-primary"><i class="glyphicon glyphicon-home"></i></a>
            <a class="btn btn-info">License in Trans</a>
        </div>
		<div>
		<?php
$qrytrans="select * from lic_trans where partner_id='".$_COOKIE['user_id']."'";
$result1=  mysql_query($qrytrans);   

echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';       
$a = mysql_num_rows($result1);
$max= ceil($a/15);
if (isset($_GET['p']))
   { 
    if ($_GET['p']<1)
        { $p=1; }
        else{
    $p= $_REQUEST['p']; }}
else
   { $p=1; }

if ($p>=$max)
   { if ($p==1)
        { $q=$r=1; }
        
     else
        { $q= $p-1;
          $r= $p;
		}
   }
elseif ($p=="1") 
       { $q= $p;
         $r= $p;
       } 
else 
   { $q= $p-1;
     $r= $p;
   }

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select * from lic_trans where partner_id='".$_COOKIE['user_id']."' order by sno limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=100% align=center style='border:1px solid lightgrey; margin:0 0 15px; text-align:center;'>"
      . "<tr style='color:white; background-color:#007ca6; height:30px;'><b>"
              . "<th style='text-align:center'>Sno</th>"
              . "<th style='text-align:left;width:15%;'>Credited Date</th>"
              . "<th style='text-align:left;width:15%;'>License Credited</th>"
              . "<th style='text-align:left;width:15%;'>License Used</th>"
//              . "<th style='text-align:left;width:15%;'>User Accounts Credit</th>"
//              . "<th style='text-align:left;width:15%;'>User Accounts Used</th>"
              . "<th style='text-align:center;width:15%;'>Price(INR)</th><th>Expiry Date</th></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    
    echo"><td style='text-align:center;'>".$i."</td>"
            . "<td style='text-align:center;'>".$rowtrans['date']."</td>"
            . "<td style='text-align:center;'>".$rowtrans['lic_cre']."</td>"
            . "<td style='text-align:center;'>".$rowtrans['lic_used']."</td>";
//    echo "<td style='text-align:center;'>".$rowtrans['user_cre']."</td>"
//            . "<td style='text-align:center;'>".$rowtrans['user_used']."</td>"
            echo "<td  style='text-align:center;'>".$rowtrans['price']."</td>"
            . "<td  style='text-align:left;'>".$rowtrans['expiry_date']."</td>";


    $i++;
}
echo '</table></div>';

?>
<center> <?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<a href='".str_replace($pag, $frt, $change)."'>First</a> | ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<a href='".str_replace($pag, $amla, $change)."'>Previous</a> | "; 
//}
for($i=1; $i<=$max; $i++)
{ 
	 if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
	  {
	$pag='p='.$_REQUEST['p'];
	  $aml='p='.$i;
	  echo " <a href='".str_replace($pag, $aml, $change)."'>";
	 
	  echo $i;
	  
	  echo "</a> |";
	}}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<a href='".str_replace($pag, $amlp, $change)."'>Next</a> | <a href='".str_replace($pag, $lst, $change)."'>Last</a>"; 
//}
    ?></center>

		</div>
		</div>
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>

