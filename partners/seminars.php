<?php 
include_once('chklogin.php');
     if ($val==1)
     {
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Seminars & Training Info Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

		 
	$myqry2 = "select * from partners where partner_id='".$_COOKIE['user_id']."'";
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
	}
	
	$myqry3 = "select sum(lic_cre) as pur_lic from lic_trans where partner_id='".$_COOKIE['user_id']."'";
	$rs3 = mysql_query($myqry3,$db);
	while($row3 = mysql_fetch_array($rs3))
	{
		$lic_cre = $row3['pur_lic'];
	}
	
	$myqry4 = "select count(r_type) as reg_user from user where r_type='".$_COOKIE['user_id']."'";
	$rs4 = mysql_query($myqry4,$db);
	while($row4 = mysql_fetch_array($rs4))
	{
		$reg_user = $row4['reg_user'];
	}
	
	$myqry5 = "select count(refral) as refral from partners where refral='".$_COOKIE['user_id']."'";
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
                    <!------------------>
                    <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:black;">Seminars & Training Information </h3>
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><th style="width:25%">sno</th><th style="width:30%">Topic</th><th style="width:20%">Venue</th><th style="width:25%">Date</th></tr>
								
								
							</table>
						
						</div>
			</div>
			</div>
                    <!------------------>
           </div>
    </div>
</div>

	 <?php include_once("footer.php");
	 
	}

 ?>