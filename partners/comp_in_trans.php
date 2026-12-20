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
		   
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
  
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Admin License In-Transactions</h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
            <div class="container-fluid">
                <div class="row centered-form">
                    <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
                    <h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
                    </div>
                    <?php
$qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and comp_type='company'";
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
$qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and comp_type='company' order by expired_date desc limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table style='border:1px solid lightgrey; margin:0 0 15px; width:100%; text-align:center;'>"
      . "<tr style='color:white; background-color:#007ca6; height:30px;'>"
      . "<th style='text-align:center'>Sno</th>"
              . "<th style='text-align:left;'>License Price</th>"
    . "<th style='text-align:center'>License Key</th>"
    . "<th style='text-align:center'>License Credited Date</th>"
    . "<th style='text-align:center'>Expired Date</th>"   
    . "<th style='text-align:center'>License Status</th>"
              . "<th style='text-align:center'>Product Type</th>" 
                   . "<th style='text-align:center'>Expiry Status</th>" 
              . "</tr>";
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
    $e_date = date('Y-m-d',strtotime($rowtrans['expired_date']));
    $dat  =date('Y-m-d');
    echo">"
    . "<td>".$i."</td>"
            . "<td>".$rowtrans['lic_price']."</td>"            
            . "<td>".$rowtrans['lic_key']."</td>"
             . "<td>".$rowtrans['cre_date']."</td>"
            . "<td>".$rowtrans['expired_date']."</td>"
           
            . "<td>".$rowtrans['status']."</td>"
            ;
   // echo "<td>".$rowtrans['comp_type']."</td>";
echo "<td>".$rowtrans['product_type']."</td>". "<td>";
//    echo $e_date;
    if($e_date>=$dat)
    {
      echo "Live";  
    }
    else{
        echo "Expired";
    }
        //$rowtrans['status'];
//            echo "</td><td>".$rowtrans['cre_date']."</td>";
   echo "</tr>";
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

	 <?php include_once("footer.php");
	 
	}

 ?>