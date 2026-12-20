<?php 
include_once('chklogin.php');
     if ($val==1)
     {
	
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Referral Earning Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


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
             <div class="col-xs-8 col-sm-8 col-md-8" style="color:#DF7401; padding:0px;">
<a href="ref_earn.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Referral Earnings</b></span></a>&nbsp;&nbsp
<!--
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>View Licence </b></span></a>
-->
</div>

</div>
		 
		<div class="row centered-form" style="min-height:420px;">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:10px; padding-top:20px; min-height:60px;">
		
		<form role="form" method="post" action="ref_earn.php">
									<div class="form-group col-xs-3 col-sm-3 col-md-3 col-md-offset-1">
			    						<h5><b>Referral Earnings for Month:</b></h5>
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
				  $bbb="and cre_date like '".$month."%'";
				  
              }
			  else
			  {
				$month = date("Y-m");
				$aaa="and date like '".$month."%'";
				$bbb="and cre_date like '".$month."%'";
			  }
			  
			   echo "<table cellspacing=0px border=1 cellpadding=4px width=70% align=center style='border:1px solid lightgrey; margin:15px auto; line-height:35px;'>";
			  
			  echo "<tr style='background-color:#CECEF6;'><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Business Partner Name:</th><th style='text-align:center'>Profit Earned by Partner</th><th style='text-align:center'>Your Profit</th></b></tr>";
			  
			  $qry="select * from partners where refral='".$_SESSION['user_id']."'";
			  $rsqry=mysql_query($qry,$db);
			  $total_profit = 0;
			  $total_fixed = 0;
			  
			  // =============  
			  while($rowqry=mysql_fetch_array($rsqry))
			  {
				$qrytrans1="select * from lic_trans where partner_id='".$rowqry['partner_id']."' $aaa";
				$rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
				//$rowtrans1 = mysql_fetch_array($rstrans1);
				$user_credited        = 0;
				$company_credited     = 0;
				$money_transaction    = 0;
				$fixed_on_transaction = 0;
				$bussiness_incentive  = 0; 
				while($row4all = mysql_fetch_assoc($rstrans1)){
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

				$fixed = $fixed_on_transaction; 
				$total_fixed += $fixed;
				$profit = $fixed * .03;	
				$total_profit += $profit; 
			   echo "<tr><td style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowqry['partner_id']." ( License - $company_credited & user - $user_credited )</td><td style='text-align:center'>Rs. ".number_format($fixed,2)."</td><td style='text-align:center'>Rs. ".number_format($profit,2)."</td></tr>";
			   
			  }
			  
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Income from Partner’s Business</th><th style='text-align:center'>Rs. ".number_format($total_fixed,2)."</th><th style='text-align:center'>Rs. ".number_format($total_profit,2)."</th></b></tr>";
			  
			  /*
			  $qry_aqu="select count(partners.partner_id) as total from partners left join partner_lic_trans on partners.partner_id=partner_lic_trans.partner_id where partners.refral='".$_COOKIE['user_id']."' $bbb";
			  $qry_aqu="select count(*) from partners inner join partner_lic_count on partners.partner_id=partner_lic_count.partner_id where partners.refral='".$_COOKIE['user_id']."' $bbb";
			  $rsqry_aqu=mysql_query($qry_aqu,$db);
			  */
			  
			 $qry_aqu="select partners.partner_id as total from partners left join partner_lic_trans on partners.partner_id=partner_lic_trans.partner_id where partners.refral='".$_COOKIE['user_id']."' $bbb group by partners.partner_id";
//			 echo $qry_aqu; 
                         $rsqry_aqu1=mysql_query($qry_aqu,$db);
			  $data=mysql_num_rows($rsqry_aqu1);
			  $rsqry_aqu=$data;
			  
			  if($rsqry_aqu<5)
			  {
			  $aqu_inc=$rsqry_aqu*600;
			  }
			  elseif($rsqry_aqu>=5 && $rsqry_aqu<10)
			  {
			  $aqu_inc=$rsqry_aqu*800;
			  }
			  elseif($rsqry_aqu>=10 && $rsqry_aqu<20)
			  {
			  $aqu_inc=$rsqry_aqu*1000;
			  }
			  elseif($rsqry_aqu>=20 && $rsqry_aqu<50)
			  {
			  $aqu_inc=$rsqry_aqu*1200;
			  }
			  elseif($rsqry_aqu>=50)
			  {
			  $aqu_inc=$rsqry_aqu*1500;
			  }
			  
			  echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Partner acquisition Income</th><th style='text-align:center'>No. of Referrals ".$rsqry_aqu."</th><th style='text-align:center'>Rs. ".number_format($aqu_inc,2)."</th></b></tr>";
			  
			  echo "<tr style='background-color:#CECEF6;'><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='text-align:center'>Total Income</th><th style='text-align:center'>Rs. ".number_format($total_profit+$aqu_inc,2)."</th></b></tr>";
			  
 			echo "</table>";


			   
			   		  
		?>
        </div>
        <!--end DASHBOARD ROW-->
      </div>
       	   
    
    <!--------------------------End Leads Charts-------------------------------->

<!----------------------- End : Your page Content ----------------------->
	 <?php include_once("footer.php");
	 
	}

 ?>
    <script>document.getElementById('conditions').click();</script> 