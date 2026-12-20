<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Borrowing List Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	  $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus="";
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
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
	  
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	  
	  
	  $qry_type="select distinct acc_t from borrowing where company_id='".$_SESSION['company_id']."' and acc_t<>''";
      $rs_type=mysql_query($qry_type) or die (mysql_error($db));
      $t_type='';
	  while($row_type = mysql_fetch_assoc($rs_type))
      {
          $t_type.='<option>'.$row_type['acc_t'].'</option>';		  
      }
	  
	  
	  $qry_level="select level from user where userid='".$_SESSION['user_id']."'";
	  $rs_level=mysql_query($qry_level,$db) or die(mysql_error($db));
	  $row_level=mysql_fetch_array($rs_level);
	  $level=$row_level['level'];
	  
	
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
	
	<div id="page-content-wrapper" style="min-height:480px;">
	

        <div class="container">
        <div class="container" style="padding:0px; margin:0px;">
		<style>
		#xyz a:link{ color:#FF8000; padding:8px; text-decoration:none; } 

#xyz a:active{ color:#FF8000; padding:8px; border-radius:5px; background-color:#E6E6E6;}
</style>
		<div style="color:#DF7401;padding:0px; margin:0px;" class="col-xs-8 col-sm-8 col-md-8">
		<a href="banking.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px;"><b>Banking Logs</b></span></a> &nbsp;
		<a href="borrowing_list.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; padding:8px; text-decoration:none; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>List Bank Transactions</b></span></a> &nbsp;
<a href="borrowing_add.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px;"><span style="font-family:verdana; font-size:14px; color:#FF8000;"><b>Add Bank Transactions</b></span></a>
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
			<form role="form" method="get" action="borrowing_list.php?p=1">
			
									<div class="form-group col-xs-1">
			    						<input type="text" name="t_id" id="t_id" class="form-control input-sm" placeholder="TransID">
			    					</div>
									
									<div class="form-group col-xs-2">
			    						<select name="t_type" class="form-control input-sm"><option value="%%">-- Trans-Type --</option><?php echo $t_type; ?></select>
			    					</div>
			    			
									<div class="form-group col-xs-2">
									<input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control input-sm">
									<option value="%%">Select Name</option>
									<?php echo $cus; ?>
									</select>
			    					</div>
									<div class="form-group col-xs-2">
			    						<select name="bank" id="bank" class="form-control input-sm" placeholder="Bank Details"><option value="%%">-- Select Bank --</option><?php echo $bank ?></select>
			    					</div> 
									<div class="form-group col-xs-2">
			    						<input type="text" name="s_date" id="s_date" class="form-control input-sm" placeholder="Select Start Date">
			    					</div>
									<div class="form-group col-xs-2">
			    						<input type="text" name="e_date" id="e_date" class="form-control input-sm" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
			    					</div>
									
								<div class="form-group col-xs-1">
			    			<input type="submit" name="submit" value="Search" class="btn btn-primary btn-block">
							</div>
			    		</form>    		
			    	
			</div>
		
		<div class="row centered-form ">
		
		
		
		<div>
		
<?php
  if(isset($_GET['submit']))
              {
				  
                  $aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and sno like '%".$_GET['t_id']."%' and acc_t like '%".$_GET['t_type']."%' and company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";
                  
              }
              else {
                  $aaa="company_id='".$_SESSION['company_id']."' and (acc_t<>'Bank Payment' and acc_t<>'Bank Income')";
                
              }
			  
$qrytrans="select * from borrowing where $aaa order by date";
$result1=  mysql_query($qrytrans);
			  
$qrytrans1="select sum(payment) as payment from borrowing where $aaa and trans_type='20'";
$rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
$rowtrans1 = mysql_fetch_array($rstrans1);
$investment=0.00+$rowtrans1['payment'];

$qrytrans2="select sum(payment) as payment from borrowing where $aaa and trans_type='17'";
$rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
$rowtrans2 = mysql_fetch_array($rstrans2);
$loan=0.00+$rowtrans2['payment'];

echo "<table cellspacing=0px cellpadding=4px width=40% align=right style='margin:5px 0; text-align:center;'><tr style='color:white;'><b><th style='text-align:right;background-color:#56b048;'>Total Investment: ".$currency."</th><th style='text-align:left;background-color:#56b048;'>".number_format($investment,2)."</th><th> &nbsp;</th><th style='text-align:right;background-color:red;'>Total Loan: ".$currency."</th><th style='text-align:left;background-color:red;'>".number_format($loan,2)."</th></b>";

echo "</tr></table><br>";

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
$qrytrans="select * from borrowing where $aaa order by date DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=120% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:center'>Trans-Id</th><th style='text-align:left'>Trans-Type</th> <th style='text-align:left'>Name(Cr/Dr)</th><th style='text-align:left'>Bank Name</th><th>Date</th><th style='text-align:left'>Cheque/Draft No</th><th style='text-align:left'>Account For</th><th style='text-align:left'>Amount(".$currency.")</th><th style='text-align:left'>Amount Paid</th><th style='text-align:left'>Interest Paid</th><th style='text-align:left'>Edit</th>";
	  
	  if($level=='admin')
	  {
	  echo "<th style='text-align:left'>Delete</th>";
	  }
	  
	  echo"</b></tr>";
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
    
	if($rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Withdraw' or $rowtrans['acc_t']=='Advance Paid')
	{
		$crdr = '(Dr)';
	}
	else if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Deposit' or $rowtrans['acc_t']=='Advance Received')
	{
		$crdr = '(Cr)';
	}
	else if($rowtrans['type']==1 or $rowtrans['type']==5 or $rowtrans['type']==6)
	{
		$crdr = '(Cr)';
	}
	else if($rowtrans['type']==2 or $rowtrans['type']==3 or $rowtrans['type']==4)
	{
		$crdr = '(Dr)';
	}
        else if($rowtrans['trans_type']==25)
	{
            if($rowtrans['acc_n']=='Deposit')
            {
            $crdr = '(Cr)';
            }
            if($rowtrans['acc_n']=='Withdraw')
            {
            $crdr = '(Dr)';
            }
	}
	
	if($rowtrans['acc_t']=='Loan Fund' or $rowtrans['acc_t']=='Investment' or $rowtrans['acc_t']=='Investment OB' or $rowtrans['acc_t']=='Loan OB' or $rowtrans['acc_t']=='Giver/Receiver OB')
	{
		$paid="<a href='borrowing_paid.php?id=".$rowtrans['sno']."' >".$rowtrans['paid']."</a>";
		$interest=$rowtrans['paid_int'];
	}
	else
	{
		$paid='NA';
		$interest='NA';;
	}
	
    echo"><td style='text-align:center;'><a href='borrowing_trans.php?p=1&id=".$rowtrans['sno']."' >".$rowtrans['sno']."</td><td style='text-align:left;'>".$rowtrans['acc_t']."</td><td style='text-align:left;'>".$rowtrans['name']."</td><td style='text-align:left;'>".$rowtrans['bank']."</td><td style='text-align:left;'>".date($rowtrans['date'])."</td><td style='text-align:left;'>".$rowtrans['mode']."</td><td style='text-align:left;'>".$rowtrans['acc_for']."</td><td style='text-align:left;'>".$rowtrans['payment'].$crdr."</td><td style='text-align:left;'>".$paid."</td><td style='text-align:left;'>".$interest."</td><td style='text-align:center;'><a href='borrowing_edit.php?id=".$rowtrans['sno']."&pay=".$rowtrans['payment']."'><span class='fa fa-edit'></a></td>";
   
    if($level=='admin')
	  {
	  echo "<td style='text-align:center;'><a href=dlt_banking.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='fa fa-remove'></span></a></td>";
	  }
    
    $i++;
}
echo '</tr></table></div>';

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


