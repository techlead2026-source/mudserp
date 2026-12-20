<?php
include_once ('chklogin.php');
if ($val == 1){

  $myqry = "select * from user where level='admin' order by company ASC";
		$rs = mysql_query($myqry,$db);
		$company = '';
		while($row = mysql_fetch_array($rs)){
		  $company .= '<option>'.$row['company'].'</option>';
		}
		
		if(isset($_POST['submit'])){
      $qry = "update user set account='yes',lead='yes',support='yes',user_no=user_no+'".$_POST['user_no']."'  where company='".$_POST['company']."' and level='admin'";
			$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
		}


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">View Licence</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>View Licence</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        View Licence
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <!------ Main Content Here------>
                      <div class="row">
                        <div class="col-md-12">
<form method="post" action="view_lic.php" >
		
		<div class="form-group col-xs-2">
		<label>Company Account</label>
		</div>
		<div class="form-group col-xs-2 col-sm-2 col-md-2">		
		<input type="hidden" name="p" value="1" />	
		<select name="company" class="form-control input-sm" required>
		<option value="">Select Company</option>
		<?php echo $company; ?>
		</select>
		</div>
		
		<div class="form-group col-xs-2" style="text-align:right;">
		<label>User Accounts No.</label>
		</div>
		<div class="form-group col-xs-1">
		<input type="number" name="user_no" class="form-control input-sm">
		</div>
		
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
		<input type="submit" name="submit" value="Assign Licence" class="btn-xs btn-primary btn-block">
		</div>
		</div>
</form>
<hr class="col-md-12" style="margin:0; margin-bottom: 10px;">
<div class="col-md-9 col-md-offset-1">
<table class="table table-bordered table-hover" style="margin-bottom: 5px;">
<form action="renew_licence.php" method="POST" >
<tr>
    <th>Company List</th>
    <td>
        <select name="company_name" class="form-control input-sm" required>
        <option value="">Select Company</option>
        <?php echo $company; ?>
        </select>
    </td>
    <td><input type="submit" name="submit" value="Renew Licence" class="btn-xs btn-primary btn-block"></td> 
</tr>
</form>
</table>
</div>
<hr class="col-md-12" style="margin:0; margin-bottom: 10px;">

<?php
$qrytrans="select * from licence_info";
$result1=  mysql_query($qrytrans);   

?>
<div class="col-md-12">
<div class="table-scrollable" style="overflow-x:scroll;">  
<?php    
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
$qrytrans="select * from licence_info order by id DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
?>
      <table class="table table-bordered table-hover">
      <?php
      echo "<tr style='border-bottom:1px solid lightgrey;'><b><td colspan='4'></td><td colspan='2' style='border:1px solid lightgrey;'><b>Account Manager</b></td><td colspan='2' style='border:1px solid lightgrey;'><b>Lead Manager</b></td><td colspan='2' style='border:1px solid lightgrey;'><b>Support Manager</b></td><td colspan='2' style='border:1px solid lightgrey;'><b>HR Manager</b></td><td colspan='2' style='border:1px solid lightgrey;'><b>Task Manager</b></td></b></tr><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:center'>Sno</th><th style='text-align:left'>Company Name</th><th style='text-align:left'>Partner ID</th><th style='text-align:left'>User Acc No</th><th style='text-align:center'>Assign Date</th><th style='text-align:center'>Expire Date</th><th style='text-align:center'>Assign Date</th><th style='text-align:center'>Expire Date</th><th style='text-align:center'>Assign Date</th><th style='text-align:center'>Expire Date</th><th style='text-align:center'>Assign Date</th><th style='text-align:center'>Expire Date</th><th style='text-align:center'>Assign Date</th><th style='text-align:center'>Expire Date</th></b></tr>";
$i=(($_GET['p']*15)-15)+1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
	
	$qry_user_no="select user_no from user where company='".$rowtrans['company']."'";
	$rs_user_no=mysql_query($qry_user_no);
	$row_user_no=mysql_fetch_array($rs_user_no);
	$user_no=$row_user_no['user_no'];
	
    echo "<tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    
    echo"><td style='text-align:center;'>".$i."</td><td style='text-align:left;'>".$rowtrans['company']."</td><td style='text-align:left;'>".$rowtrans['partner_id']."</td><td style='text-align:center;'>".$user_no."</td><td style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['acc_cre']."</td><td style='text-align:center;'>".$rowtrans['acc_exp']."</td>";
    echo "<td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['lead_cre']."</td><td  style='text-align:center;'>".$rowtrans['lead_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['support_cre']."</td><td  style='text-align:center;'>".$rowtrans['support_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['hr_cre']."</td><td  style='text-align:center;'>".$rowtrans['hr_exp']."</td><td  style='text-align:center; border-left:1px solid lightgrey;'>".$rowtrans['task_cre']."</td><td  style='text-align:center;'>".$rowtrans['task_exp']."</td>";


    $i++;
}
?>
</table></div></div>


<div class="col-md-12">
<div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number col-md-12">
  <ul style="visibility: visible;" class="pagination">
<?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."'>First</a></li> ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amla, $change)."'>Previous</a></li> "; 
//}
for($i=1; $i<=$max; $i++)
{ 
	 if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
	  {
	$pag='p='.$_REQUEST['p'];
	  $aml='p='.$i; ?>
	  <li class='<?php if($_REQUEST['p'] == $i){ echo "active";} else { echo "prev"; } ?>'><a href='<?=str_replace($pag, $aml, $change);?>'>
	 
	 <?php echo $i;
	  
	  echo "</a></li> ";
	}}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amlp, $change)."'>Next</a></li>  <li class='prev'><a href='".str_replace($pag, $lst, $change)."'>Last</a></li>"; 
//}
    ?></ul>
  </div>
</div>






                          </div>
                      </div>
                      <!------ Main Content Here #END------>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
