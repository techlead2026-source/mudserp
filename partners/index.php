<?php 
include_once('chklogin.php');
     if ($val==1)
     {
	
	visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
$myqry2 = "select * from partners where partner_id='".$_SESSION['user_id']."'";
	$rs2 = mysql_query($myqry2,$db);
	while($row2 = mysql_fetch_array($rs2))
	{
	$avail_lic2=$row2['licence_no'];
	$used_lic2=$row2['used_lic'];
	$name=$row2['name'];
	$partner_id=$row2['partner_id'];
	$company=$row2['company'];
	$email=$row2['email'];
	$contact=$row2['contact'];
	$cre_date=$row2['cre_date'];
        $password=$row2['password'];
        $heading=$row2['heading'];
        $alert_email=$row2['alert_email'];
	}
	
	$myqry3 = "select sum(lic_cre) as pur_lic from lic_trans where partner_id='".$_SESSION['user_id']."'";
	$rs3 = mysql_query($myqry3,$db);
	while($row3 = mysql_fetch_array($rs3))
	{
		$lic_cre = $row3['pur_lic'];
	}
	
	$myqry4 = "select count(r_type) as reg_user from user where r_type='".$_SESSION['user_id']."'";
	$rs4 = mysql_query($myqry4,$db);
	while($row4 = mysql_fetch_array($rs4))
	{
		$reg_user = $row4['reg_user'];
	}
	
	$myqry5 = "select count(refral) as refral from partners where refral='".$_SESSION['user_id']."'";
	$rs5 = mysql_query($myqry5,$db);
	while($row5 = mysql_fetch_array($rs5))
	{
		$refral = $row5['refral'];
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
          <h1>Dashboard <small>reports & statistics</small></h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
        <div class="container-fluid">
            <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
		<h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
		</div>
       
        <div class="col-xs-6 col-sm-6 col-md-4">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;">Company License Information </h3>
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td>Total Purchase License</td><td><?php echo $lic_cre+0; ?></td></tr>
								<tr><td>Total Available License</td><td><?php echo $avail_lic2; ?></td></tr>
								<tr><td>Total Used License</td><td><?php echo $used_lic2; ?></td></tr>
							</table>
						
						</div>
			</div>
		</div>
		
            <div class="col-xs-6 col-sm-6 col-md-4">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;">General Information </h3>
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td>Total Registered Companies</td><td><?php echo $reg_user; ?></td></tr>
								<tr><td>Total Registered Business Partners</td><td><?php echo $refral; ?></td></tr>
								<tr><td>Total Seminar & Training Attended</td><td>--</td></tr>
							</table>
						
						</div>
			</div>
		</div>
            <div class="col-xs-6 col-sm-6 col-md-4">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		  <h3 class="panel-title" style="text-align:left; color:white;">Available Licenses</h3>
                                        
			 			</div>
			 			<div class="panel-body">
                                                     <?php  $myqry = "select * from partners where partner_id='".$_COOKIE['user_id']."'";
	$rs = mysql_query($myqry,$db);
	while($row = mysql_fetch_array($rs))
	{
	$avail_lic=$row['licence_no'];
	$used_lic=$row['used_lic'];
	
	$avail_user=$row['user_no'];
	$used_user=$row['used_user'];
	}
	?>
							<table class="table table-striped">
                                                            <tr>
                                                            <td>Available Company Licenses:</td>
                                                            <td><?php if(isset($avail_lic)){echo $avail_lic;} ?></td> </tr>
                                                            <tr>
                                                            <td>Used Company Licenses:</td>
                                                            <td><?php if(isset($used_lic)){echo $used_lic;} ?></td>
                                                        </tr>
	<tr>
            <td>Available User License:</td>
            <td><?php if(isset($avail_user)){echo $avail_user;} ?></td><tr></tr>
             <td>User Licenses Credited:</td>
             <td><?php if(isset($used_user)){echo $used_user;}  ?></td>
	</tr>
								 
							</table>
						
						</div>
			</div>
		</div>
		
		<div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
                            <h3 class="panel-title" style="text-align:left; color:white;">Personal Information</h3>
                                        
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td style="width:25%">Name:</td><td style="width:30%"><?php echo $name; ?></td><td style="width:20%">Partner ID:</td><td style="width:25%"><?php echo $partner_id; ?></td></tr>
								<tr><td>Company Name:</td><td><?php echo $company; ?></td><td>Contact Number:</td><td><?php echo $contact; ?></td></tr>
								<tr><td>Account Creation Date:</td><td><?php echo $cre_date; ?></td><td>Email ID:</td><td><?php echo $email; ?></td></tr>
								
							</table>
						
						</div>
			</div>
		</div>
		</div>
     </div>
        <!--end DASHBOARD ROW-->
      </div>
       	   
    
    <!--------------------------End Leads Charts-------------------------------->

<!----------------------- End : Your page Content ----------------------->
	 <?php include_once("footer.php");
	 
	}

 ?>
    