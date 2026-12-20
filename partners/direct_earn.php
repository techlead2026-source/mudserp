<?php 
include_once('chklogin.php');
     if ($val==1)
     {
          visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Direct Earning Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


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
  	<script>
$(function() {
$('.monthYearPicker').datepicker( {
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    onClose: function(dateText, inst) { 
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1));
    }
});
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Dashboard <small>reports & statistics</small></h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
            <div class="container-fluid">
                <div class="row centered-form">
                    <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
                    <h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
                    </div>
                    <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:10px; padding-top:20px; min-height:60px;">
		
		<form role="form" method="post" action="direct_earn.php">
									<div class="form-group col-xs-3 col-sm-3 col-md-3 col-md-offset-1">
			    						<h5><b>Direct Earnings for Month:</b></h5>
			    					</div>
									
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    						<input type="text" name="myDate" id="myDate" class="form-control input-sm monthYearPicker" value="<?php echo date("F Y"); ?>" placeholder="Select End Date" autocomplete="off" required>
			    					</div>
									
								<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    			<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
							</div>
		</form> 
		
		</div>

				<?php
		
		if(isset($_POST['submit']))
              {
				  $old_date = $_POST['myDate'];
				  $month1 = strtotime($old_date);
				  $month = date("Y-m",$month1);
				  $aaa="and date like '".$month."%'";
              }
			  else
			  {
				$month = date("Y-m");
				$aaa="and date like '".$month."%'";
			  }
			  
	//=========== TOTAL PRICING ==================	  
		$qrytranspp="select * from lic_trans where partner_id='".$_SESSION['user_id']."' $aaa";
		$rstranstt = mysql_query($qrytranspp, $db) or die (mysql_error($db));
		//$rowtrans1 = mysql_fetch_array($rstrans1);
		$user_credited        = 0;
		$company_credited     = 0;
		$money_transaction    = 0;
		$fixed_on_transaction = 0;
		$bussiness_incentive  = 0; 
		while($row4all = mysql_fetch_assoc($rstranstt)){
			$user_credited     += $row4all['user_cre'];
			$company_credited  += $row4all['lic_cre'];
			$money_transaction += $row4all['price'];
		}
		if($company_credited < 10) { // You are Silver Partner
			$fixed_on_transaction = $money_transaction * 0.30;
		}elseif($company_credited > 9 && $company_credited < 25){ // You are Gold Partner
			$fixed_on_transaction = $money_transaction * 0.35;
		}
		elseif($company_credited > 24){ //You are Platinum Partner
			$fixed_on_transaction = $money_transaction * 0.40;
		}
		//echo "Fixed on Transaction : ".$fixed_on_transaction."<br />"."company_credited : ".$company_credited."<br />"."money_transaction : ".$money_transaction."<br />";
		//=============== BUSSINESS INCENTIVE  =========================
		$benMnth = 0;
		function date_quarter(){
			$cu_month = date('n');
			if ($cu_month <= 3){ return 1;}
			elseif ($cu_month > 3 && $cu_month <= 6){  return 2;}
			elseif ($cu_month > 6 && $cu_month <= 9){ return 3;}
			else{ return 4;}
		}
		$resmo = date_quarter();
		
		$cu_month = date('n');
		$cu_year = date('Y');//echo $cu_year;
		switch (date_quarter()) {
			case 1:
			$qryExtra = "AND date BETWEEN '$cu_year-01-01' AND '$cu_year-03-31'";$benMnth = "3";//	echo "date Range(quarter $resmo) : ".$qryExtra;	
			break;
			case 2:
			$qryExtra = "AND date BETWEEN '$cu_year-04-01' AND '$cu_year-06-30'";$benMnth = "6";//	echo "date Range(quarter $resmo) : ".$qryExtra;	
			break;
			case 3:
			$qryExtra = "AND date BETWEEN '$cu_year-07-01' AND '$cu_year-09-30'";$benMnth = "9";//	echo "date Range(quarter $resmo) : ".$qryExtra;	
			break;
			case 4:
			$qryExtra = "AND date BETWEEN '$cu_year-10-01' AND '$cu_year-12-31'";$benMnth = "12";//	echo "date Range(quarter $resmo) : ".$qryExtra;	
			break;
		}
		$qrytransff="select SUM(price) as price from lic_trans where partner_id='".$_SESSION['user_id']."' $qryExtra ";
		//echo $qrytransff;
		$rstransff = mysql_query($qrytransff, $db) or die (mysql_error($db));
		$qyerterlyMoney = mysql_fetch_assoc($rstransff);
		$money_transaction_qrtr = $qyerterlyMoney['price'];
		//echo "<br />"."Transaction Quarterly - ".$money_transaction_qrtr;
		
		if($money_transaction_qrtr <= 300000){
			$bussiness_incentive = $money_transaction_qrtr * 0.05 ;
		}elseif($money_transaction_qrtr >= 310000 && $money_transaction_qrtr <= 500000 ){
			$bussiness_incentive = $money_transaction_qrtr * 0.05 ;
			$free_incentive = "<b>2</b> company license <br /> <b>5</b> user license"; 
		}elseif($money_transaction_qrtr >= 510000 && $money_transaction_qrtr <= 1000000 ){
			$bussiness_incentive = $money_transaction_qrtr * 0.07 ;
			$free_incentive = "<b>3</b> company license <br /> <b>7</b> user license";
		}
		//echo "<br />"."Your Bussiness Allowance is ".$bussiness_incentive."<br />";
		//echo "<br />"."Beneficiary month  is ".$benMnth."<br />";
		//echo "<br />"."Current Month is ".$cu_month."<br />";
		
		
		function showIncentive($cccz,$vvvz,$bus_val){
			if($cccz == $vvvz){
				$bus_val = number_format($bus_val,2);
				echo "<b>Rs. ".$bus_val."</b><br />";
				if(isset($free_incentive)){echo "<div><center>( $free_incentive )</center></div>"; }
			}
			else{
				echo "RS. 0.00";
			}
		}
		//================ NET DIRECT ==========================
		if($benMnth == $cu_month){	$b_in = $bussiness_incentive;	}	else{ $b_in = 0; }
		$net_profit = $fixed_on_transaction + $b_in;			


			  echo "<table cellspacing=0px border=1 cellpadding=4px width=70% align=center style='border:1px solid lightgrey; margin:15px auto; line-height:35px;'>";
			  echo "<tr style='background-color:#CECEF6;'><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Earnings Type</th><th style='text-align:center'>Amount(INR)</th></b></tr>";
			  echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fixed Percentage on Business Volume:</th><th style='text-align:center'>Rs. ".number_format($fixed_on_transaction,2)."</th></b></tr>";
			  //echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;License Activation allowance:</th><th style='text-align:center'>Rs. ".number_format($act_all,2)."</th></b></tr>";
			  //echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;License Activation Bonus:</th><th style='text-align:center'>Rs. ".number_format($cli_act,2)."</th></b></tr>";
			  echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Business Incentive:</th><th style='text-align:center'>";
			  showIncentive($benMnth,$cu_month,$bussiness_incentive);
			  echo "</th></b></tr>";
			  echo "<tr style='background-color:#CECEF6;'><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Direct Earnings:</th><th style='text-align:center'>Rs. ".number_format($net_profit,2)."</th></b></tr></table>";
		?>
		
		 
           </div>
    </div>
</div>

	 <?php include_once("footer.php");
	 
	}

 ?>