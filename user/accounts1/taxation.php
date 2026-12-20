<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Account Audit/Taxation Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 				
		 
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
	
	$qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 


 ?>

<!----------------------- Start : Your page Content ----------------------->
 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li class="active">Company Taxation</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Company Taxation</h1>
        </section>
        <!--
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                      <a href="taxation.php">Company Taxation</a>
                  </li>
                  
                </ul>
              </div>
            </div>
          </div>
        </section>
		-->
          <div class="container-fluid">
            <div class="row">
                <!--puc logs-->
                <div id="pur-logs">
                  <div class="col-md-12 col-sm-12">
                    <div class="bill-form extpad">
                      <form class="form-body" method="get" action="taxation.php">
                       <div class="col-md-3 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                          </div>
                        </div>
                        <div class="col-md-3 no-padd-rht">
                          <div class="form-group">
                            <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <button type="submit" name="submit" class="btn btn-primary btn-block no-border-radius">Submit</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="container-fluid">
                    <div class="row">
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info blue">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info red">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info green">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info purple">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info blue">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="rate-info red">
                          <div class="num">
                          </div>
                          <div class="info">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          Tax Calculation as on date
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                          
                            
<?php
if(isset($_GET['submit']))
              {
		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}				  
		
				
                  $aaa="and date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
                  
              }
              
	  
				else{
					$aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
					
				}

 
 $qrytrans1="select sum(amount) as income from profit_loss where acc_type='Income' $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$income = $rowtrans1['income'];

$qrytrans2="select sum(amount) as oth_income from profit_loss where acc_type='Other Income' $aaa";
      $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
	$rowtrans2 = mysql_fetch_array($rstrans2);
$oth_income = $rowtrans2['oth_income'];

$profit = $income + $oth_income;

$qrytrans3="select sum(amount) as expenses from profit_loss where acc_type='Expenses' $aaa";
      $rstrans3 = mysql_query($qrytrans3, $db) or die (mysql_error($db));
	$rowtrans3 = mysql_fetch_array($rstrans3);
$expenses = $rowtrans3['expenses'];

$qrytrans4="select sum(amount) as oth_expenses from profit_loss where acc_type='Other Expenses' $aaa";
      $rstrans4 = mysql_query($qrytrans4, $db) or die (mysql_error($db));
	$rowtrans4 = mysql_fetch_array($rstrans4);
$oth_expenses = $rowtrans4['oth_expenses'];


$qrytrans5="select sum(amount) as purchase from profit_loss where acc_type='Purchase' $aaa";
      $rstrans5 = mysql_query($qrytrans5, $db) or die (mysql_error($db));
	$rowtrans5 = mysql_fetch_array($rstrans5);
$purchase = $rowtrans5['purchase'];


$ttl_exp = $expenses + $oth_expenses;

$surplus = $profit - $ttl_exp - $purchase;	
//reserve and surplus calculation starts

// Tax Calculation Starts
$qrytrans6="select type from user where level='admin' and company='".$_SESSION['company']."'";
      $rstrans6 = mysql_query($qrytrans6, $db) or die (mysql_error($db));
	$rowtrans6 = mysql_fetch_array($rstrans6);
	
	if($surplus <= 0)
	{
			$tax = 0;
	}
	else{
	if($rowtrans6['type']=='Proprietary')
	{
		if($surplus > 1000000)
		{
		$slab4 = ($surplus - 1000000) * .3;
		$slab3 = 500000 * .2;
		$slab2 = 250000 * .1;
		}
		elseif($surplus > 500000 && $surplus <= 1000000)
		{
			$slab4 = 0;
			$slab3 = ($surplus - 500000) * .2;
			$slab2 = 250000 * .1;
		}
		elseif($surplus > 250000 && $surplus <= 500000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = ($surplus - 250000) * .1;
		}
		elseif($surplus > 0 && $surplus <= 250000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = 0;
		}
		$tax = $slab4 + $slab3 + $slab2;
		
	}
	else{
	$tax = $surplus * .3;
	}	
	}	  
// Tax Calculation Ends  
			  
 echo "<table cellspacing=0px border=1 cellpadding=4px width=60% align=center style='border:1px solid lightgrey; margin:15px auto; line-height:35px;'>";
			 
			   echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Profit/Loss before Tax as per Profit/Loss Statement:</th><th style='text-align:center'>".$currency." ".number_format($surplus,2)."</th></b></tr>";
			   
			  
			   echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Tax Payable:</th><th style='text-align:center'>".$currency." ".number_format($tax,2)."</th></b></tr>";
			  
			   echo "</table>";
			   
			 

?>
                            </tbody>
                          </table>
                        
                        </div>
                      </div>
                        
                    </div>
                  
                  </div>
                </div>
              </div>
          </div>
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 
 <?php include_once("footer.php"); ?>

 <?php
} //end of check login if condition
?>

