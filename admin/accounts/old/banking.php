<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Banking Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

      
         if(date("m")>3)
	{
	$year = date("Y");
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
	}
	else {
	$year = date("Y")-1;
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
	}
	
	$qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from expenses where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
		  
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';	
		  
      }
	  
	  $qrytra="select distinct t_type from bank_trans where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $trans_type='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $trans_type.='<option value="'.$rst['t_type'].'">'.$rst['t_type'].'</option>';
      }
	
	
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<style type="text/css">
a:active {
   color: red;
}
</style>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	

        <div class="container">
        <div class="container" style="padding:0px; margin:0px;">
		
		<style>
		#xyz a:link{ color:#FF8000; padding:8px; text-decoration:none; } 

#xyz a:active{ color:#FF8000; padding:8px; border-radius:5px; background-color:#E6E6E6;}
</style>
<div style="color:#DF7401;padding:0px; margin:0px;" class="col-xs-8 col-sm-8 col-md-8">
<a href="banking.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; border-top-right-radius:5px; text-decoration:none; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Banking Logs</b></span></a> &nbsp; 
<a href="borrowing_list.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>List Bank Transactions</b></span></a> &nbsp; 
<a href="borrowing_add.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Bank Transactions</b></span></a>&nbsp;
<a href="banking_ob.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Opening Balance</b></span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/bank.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Bank</span></a>
</div>
<div style="color:#DF7401;" class="col-xs-2 col-sm-2 col-md-2">		
<a href="../ledger/employee_add.php?p=1" class="btn-xs btn-primary btn-block" style="float:right; text-decoration:none; font-size:14px;text-align:center"><span style="font-family:verdana; font-size:14px;">Add New Cr/Dr</span></a>
</div>
</div>
		
			 
			 <div class="row centered-form" style="background-color:#e1e8f0; padding-top:20px;">
			<form role="form" method="get" action="banking.php?p=1">
			
									<div class="form-group col-xs-1 col-sm-1 col-md-1">
			    						<input type="text" name="t_id" id="t_id" class="form-control input-sm" placeholder="Tra. ID">
			    					</div>
									
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<select name="type" id="type" class="form-control input-sm" required><option value="%%">Select Trans-Type</option><?php echo $trans_type; ?></select>
			    					</div>
									
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
									<input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control input-sm" placeholder="Customer Name"><option value="%%">-- Debited To/Credited From --</option><?php echo $cus ?></select>
			    					</div>
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<select name="bank" id="bank" class="form-control input-sm" placeholder="Bank Details"><option value="%%">-- Select Bank --</option><?php echo $bank ?></select>
			    					</div> 
									
									
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<input type="text" name="s_date" id="s_date" class="form-control input-sm" value="<?php echo $date; ?>" placeholder="Select Start Date">
			    					</div>
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<input type="text" name="e_date" id="e_date" class="form-control input-sm" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
			    					</div>
									
								<div class="form-group col-xs-1 col-sm-1 col-md-1">
			    			<input type="submit" name="submit" value="Search" class="btn btn-primary btn-block">
							</div>
			    		</form>    		
			    	
			</div>
		
		<div class="row centered-form ">
		
		
		
		<div>
		
<?php



		
		
	

 
              if(isset($_GET['submit']))
              {
				  
                  $aaa="and date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";
                
                  $sdate=$_GET['s_date'];  
                $edate=$_GET['e_date'];
                $userid=$_GET['userid'];
                $bank=$_GET['bank'];
                $type=$_GET['type'];
                $tid=$_GET['t_id'];
              }
              else {
                  $aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
                $sdate=$date;  
                $edate=$cdate;
                $userid='%%';
                $bank='%%';
                $type='%%';
                $tid='%%';
              }
		$qrytrans="select * from bank_trans where (credit <> 0 or debit <> 0) $aaa order by date";
$result1=  mysql_query($qrytrans);
			  
			  $qrytrans1="select sum(credit) as credit, sum(debit) as debit from bank_trans where (credit <> 0 or debit <> 0) $aaa ";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$credit=0.00+$rowtrans1['credit'];
$debit =0.00+$rowtrans1['debit'];
echo "<table cellspacing=0px cellpadding=4px width=70% align=right style='margin:5px 0; text-align:center;'><tr style='color:white;'><b><th style='text-align:right; background-color:#0095c7;'>Total Credit(Cr): ".$currency."</th><th style='text-align:left;background-color:#0095c7;'>".number_format($credit,2)."</th><th> &nbsp;</th><th style='text-align:right;background-color:#de3c41;'>Total Debit(Dr): ".$currency."</th><th style='text-align:left;background-color:#de3c41;'>".number_format($debit,2)."</th><th> &nbsp;</th></b><th>";

echo ' <form action="banking_download.php" method="get"> ';
echo ' <table align="left" ><tr><td><input type="hidden" name="userid" value="'.$_GET['userid'].'"><input type="hidden" name="bank" value="'.$_GET['bank'].'"><input type="hidden" name="type" value="'.$_GET['type'].'"><input type="hidden" name="t_id" value="'.$_GET['t_id'].'"></td>';
echo ' <td><input type="hidden" name="s_date" value="'.$sdate.'"></td><td><input type="hidden" name="e_date" value="'.$edate.'"></td><td><img src="../images/excel.png" width="22"><input style="background-color:#56b048; color:white;" type="submit" value="Export Banking Logs"></td>';
echo ' </tr></table></form> ';
echo "</th><th>";
?>
<form role="form" method="post" action="banking_print.php" target="_blank">
    <input type='hidden' name='ps_date' value="<?php echo $sdate; ?>">
    <input type='hidden' name='pe_date' value="<?php echo $edate; ?>">
    <input type='hidden' name='userid' value="<?php echo $userid; ?>">
    <input type='hidden' name='bank' value="<?php echo $bank; ?>">
    <input type='hidden' name='type' value="<?php echo $type; ?>">
    <input type='hidden' name='tid' value="<?php echo $tid; ?>">
<input type="submit" name="submit" value="Print Statement" class="fa fa-print" style="background-color: #0000cc; height:27px; color:white; font-weight: bold;">
</form>
<?php
echo "</th></tr></table><br>";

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
$qrytrans="select * from bank_trans where (credit <> 0 or debit <> 0) $aaa order by date DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=150% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:left'> &nbsp;&nbsp; T-Type.</th><th style='text-align:left'>T-id</th><th style='text-align:left'>Bank Name</th><th>Date</th><th style='text-align:left'>Payment Mode</th><th style='text-align:left'>Cheque/Draft/Ref No</th><th style='text-align:left'>Credit(Cr)</th><th style='text-align:left'>Debit(Dr)</th><th style='text-align:left'>Account For</th><th style='text-align:left'>Debited To/Credited From</th></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
        
    
        $o=1;
    }
    else{
		echo' style="background-color:#cfeafc; "';
        $o=0;
    }
    
	if($rowtrans['trans_id']!='0' && $rowtrans['debit']=='0.00')
	{
		
		$salesid="select sales_id from sales_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $sales = mysql_query($salesid, $db) or die (mysql_error($db));
	$sale = mysql_fetch_array($sales);
		
		$tid=$sale['sales_id'];
		//$type='Sale';
	}
	elseif($rowtrans['trans_id']!='0' && $rowtrans['credit']=='0.00')
	{
		
		$purchaseid="select purchase_id from purchase_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $purchase = mysql_query($purchaseid, $db) or die (mysql_error($db));
	$purc = mysql_fetch_array($purchase);
		
		$tid=$purc['purchase_id'];
		//$type='Purchase';
	}
	elseif($rowtrans['exp_id']!='0')
	{
		$tid=$rowtrans['exp_id'];
		//$type='Expense';
	}
	elseif($rowtrans['b_id']!='0')
	{
		$tid=$rowtrans['b_id'];
		//$type='Borrowing';
	}
	elseif($rowtrans['salary_id']!='0')
	{
		
		$salaryid="select sal_id from salary_trans where sno = '".$rowtrans['salary_id']."' and company='".$_SESSION['company']."'";
      $salary = mysql_query($salaryid, $db) or die (mysql_error($db));
	$salary = mysql_fetch_array($salary);
		$tid=$salary['sal_id'];
		//$type='Salary';
	}
	
    echo"><td style='text-align:left;'> &nbsp;&nbsp; ".$rowtrans['t_type']."</td><td style='text-align:left;'>".$rowtrans['c_id']."</td><td style='text-align:left;'>".$rowtrans['bank']."</td><td style='text-align:left;'>".date($rowtrans['date'])."</td><td style='text-align:left;'>".$rowtrans['p_mode']."</td><td style='text-align:left;'>".$rowtrans['draft']."</td><td style='text-align:left;'>".$rowtrans['credit']."</td><td style='text-align:left;'>".$rowtrans['debit']."</td><td style='text-align:left;'>".$rowtrans['service']."</td><td style='text-align:left;'>".$rowtrans['name']."</td>";
    echo "";
	    echo"</tr>";
    
    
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
    ?><p style="float:right;">Page No:<?php echo $p ?></p></center>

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

