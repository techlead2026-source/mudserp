<!DOCTYPE html>
<?php
require('chklogin.php');
 if ($val==1)
     {  
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
        
?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	 
  </head>
  <body>
  <div id="main">
    <?php include_once('header1.php'); ?>
    <?php include_once('submenu.php'); ?>
      
      <!-- update profile -->
      <?php
      if (isset($_POST['submit']))
         {
            $qry_update="update customer set contact='".mysql_real_escape_string($_POST['contact'])."' ,userid='".mysql_real_escape_string($_POST['name'])."', password='".mysql_real_escape_string($_POST['password'])."',address='".mysql_real_escape_string($_POST['address'])."' where sno='".$row_name['sno']."' and company='".$_SESSION['company']."'";
            $rstrans = $conn->query($qry_update);
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Dashboard/Profile Updated Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

            print'<script>alert ("Updated Successfully");window.location="dashboard.php"</script>'; 
            
         }
      
      /*********
      * calculation of Total Tickets
      */
     $qry_tkt_ttl="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."'";
     $rs_tkt_ttl=$conn->query($qry_tkt_ttl);
     $tkt_ttl = $rs_tkt_ttl->fetch_assoc();
     
     
    /*********
      * calculation of critical Priority Tickets
      */
     $qry_tkt_crit="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='High'";
     $rs_tkt_crit=$conn->query($qry_tkt_crit);
     $tkt_critical = $rs_tkt_crit->fetch_assoc();

     /*********
      * calculation of High Priority Tickets
      */
     $qry_tkt_high="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='High'";
     $rs_tkt_high=$conn->query($qry_tkt_high);
     $tkt_high = $rs_tkt_high->fetch_assoc();
         
     
     /*********
      * calculation of Medium Priority Tickets
      */
     $qry_tkt_medium="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Medium'";
     $rs_tkt_medium=$conn->query($qry_tkt_medium);
     $tkt_medium = $rs_tkt_medium->fetch_assoc();
     
     
     /*********
      * calculation of Low Priority Tickets
      */
     $qry_tkt_low="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Low'";
     $rs_tkt_low=$conn->query($qry_tkt_low);
     $tkt_Low = $rs_tkt_low->fetch_assoc();

     /*********
      * calculation of Very Low Priority Tickets
      */
     $qry_tkt_vlow="select count(*) as total from support_tktdetails where cust_id='".$row_name['email']."' and level='Low'";
     $rs_tkt_vlow=$conn->query($qry_tkt_vlow);
     $tkt_veryLow = $rs_tkt_vlow->fetch_assoc();


     ?>
      
      
      
      
      <div id="page-content-wrapper" style="min-height: 490px;">
	<div style="margin:1.5%;">        
            <ol class="breadcrumb">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active">Student Area</li>
            </ol>
            </div>
          <div class="container">
    <div class="row">
        
        <div class="col-md-3 pull-md-left sidebar">
                    <div menuItemName="Client Details" class="panel panel-default">
        <div class="panel-heading1">
            <h3 class="panel-title">
                <i class="fa fa-user"></i>&nbsp; Student Info
                            </h3>
        </div>
            <div class="panel-body" style="font-size: 12px;">
                <p><strong><?php echo $row_name['name']; ?></strong><br/><strong><?php echo $row_name['userid']; ?></strong><br/><strong><?php echo $row_name['contact']; ?></strong></p><p><pre><?php echo $row_name['address'] ?></pre></p>
            </div>
            <div class="panel-footer1 clearfix">
                    <a href="" class="btn btn-success btn-sm btn-block" id="profileUpdate" data-toggle="modal" data-target="#updateModal">
        <i class="fa fa-pencil"></i> &nbsp;Edit
    </a>
            </div>
            </div>
    
            </div>
        
        <div class="col-sm-9 col-md-9">
            
            <div class="row" style="margin: 0px 2px 5px 2px;">
                
                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6; border-right: 1px solid grey;">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa-cube"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_ttl['total']; ?></div>
                <div class="title"><b>TOTAL TICKETS</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid yellowgreen;"></div>
                </div>

                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6; border-right: 1px solid grey;">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa fa-comments"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_critical['total']; ?></div>
                <div class="title"><b>CRITICAL PRIORITY</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid chocolate;"></div>
                </div>

                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6; ">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa fa-comments"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_high['total']; ?></div>
                <div class="title"><b>HIGH PRIORITY</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid red;"></div>
                </div>
                
               
    </div>
                <div class="row" style="margin: 0px 2px 30px 2px;">
              
                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6; border-right: 1px solid grey;">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa fa-comments"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_medium['total']; ?></div>
                <div class="title"><b>MEDIUM PRIORITY</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid #138de6;"></div>
                </div>
                
                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6; border-right: 1px solid grey;">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa fa-comments"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_Low['total']; ?></div>
                <div class="title"><b>LOW PRIORITY</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid #ff9933;"></div>
                </div>

                <div class="col-sm-4 col-xs-6 tile" style="background-color: #ecebeb; color: #138de6;">
                <div class="icon" style="font-size: 40px; float: right;"><i class="fa fa fa-comments"></i></div>
                <div class="stat" style="font-size: 40px;"><?php echo $tkt_veryLow['total']; ?></div>
                <div class="title"><b>VERY LOW PRIORITY</b></div>
                <div style="margin: 10px auto 20px; border: 1px solid GREY;"></div>
                </div>
    </div>
         
            <div class="client-home-panels">
    <div class="row">
        <div class="col-sm-6">
            <div menuItemName="Recent News" class="panel panel-default panel-accent-asbestos">
                <div class="panel-heading1">
                    <h3 class="panel-title">
                    <div class="pull-right">
                        <!--<a href="news.php" class="btn btn-default bg-color-asbestos btn-xs">
                            <i class="fa fa-arrow-right"></i>View All
                        </a>-->
                    </div>
                    <i class="fa fa-newspaper-o"></i>&nbsp; Recent News
                    </h3>
                </div>
                <div class="list-group" style="height: 180px; overflow-y: scroll;">
                    <?php
                $qry_news="select * from support_news where company_id='".$_SESSION['company_id']."' order by news_id desc limit 10";
                $rs_news=$conn->query($qry_news);
                while($row_news=$rs_news->fetch_assoc())
                {
                echo "<a data-toggle='modal' href='news_view.php?id=".$row_news['news_id']."' data-target='#ModalViewNews' data-backdrop='static' data-keyboard='false' class='list-group-item'><b>".$row_news['heading']."</b><br /><small>Posted on: ".$row_news['date']."</small></a>";
                }
                ?>
                </div>
                <div class="panel-footer1"> </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div menuItemName="Recent Support Tickets" class="panel panel-default panel-accent-blue">
                <div class="panel-heading1">
                    <h3 class="panel-title">
                    <div class="pull-right">
                        <a href="ticket_open.php" class="btn btn-default bg-color-blue btn-xs"><i class="fa fa-plus"></i>                                        Open New Ticket
                        </a>
                    </div>
                    <i class="fa fa-comments"></i>&nbsp; Recent Helpdesk Tickets
                    </h3>
                </div>
                <div class="list-group" style="height: 180px; overflow-y: scroll;">
                
                <?php
                $qry_tkt="select * from support_tktdetails where cust_id='".$row_name['email']."' order by tkt_id desc limit 4";
                $rs_tkt=$conn->query($qry_tkt);
                while($row_tkt=$rs_tkt->fetch_assoc())
                {
                echo "<a href='ticket_list.php?p=1' class='list-group-item'><strong>#".$row_tkt['tkt_id']." -  ".$row_tkt['subject']." </strong> <label class='label status-closed'>".$row_tkt['status']."</label><br /><small>Last Updated: ".$row_tkt['date']."</small></a>";
                }
                ?>
                </div>
                <div class="panel-footer1"></div>
                </div>
                                                   
        </div>
    </div>
</div>



        </div><!-- /.main-content -->
      
            
        </div>
                
    </div>
</div>	
    
      
<!-- Modal for profile update -->
<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Update your profile</h4>
      </div>
      <div class="modal-body">
        <!-- form code starts -->
	
		<div class="panel-body">
                    <form role="form" method="post" action="dashboard.php">
			    			
			<div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Student's Name</label>
                        <input type="text" name="company" value="<?php echo $row_name['name']; ?>" readonly="true" class="form-control input-sm" placeholder="Fill Your Name" required>
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Praent's Name</label>
			<input type="text" name="name" value="<?php echo $row_name['userid']; ?>" class="form-control input-sm" placeholder="Fill Your Parent's Name" required>
			</div>
			</div>
							
			<div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Email ID</label>
                        <input type="email" name="email" value="<?php echo $row_name['email']; ?>" readonly="true" class="form-control input-sm">
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Password</label>
											<div class="row">
											  <div style="width:6%;float:left;">&nbsp;</div>
											  <div style="width:40%; float:left;">
												<input type="password" style="font-size:14px;" name="password" id="password" class="form-control input-sm" value="<?php echo $row_name['password'] ?>" readonly />
											  </div>
											  <div style="width:50%; float:left;margin-left:3px;">
												<input type="button" name="chang_psw" value="Change Password" style="color:white; font-size:11px; font-weight:bold;" data-toggle="modal" data-target="#myModal" class="btn btn-success btn-block">
											  </div>
											</div>
			</div>
			</div>
			
                        <div class="row">
			<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
			<label>Contact No</label>
			<input type="text" name="contact" pattern="[0-9]{10}" maxlength="10" title="Enter 10 digit mobile No." value="<?php echo $row_name['contact']; ?>" class="form-control input-sm" placeholder="Contact No" required>									
			</div>
									
			<div class="form-group col-xs-5 col-sm-5 col-md-5">
			<label>Address</label>
                        <textarea name="address" class="form-control input-sm" required><?php echo $row_name['address']; ?>                         </textarea>
			</div> 
			</div>						
			<div class="row">
			<div class="form-group col-xs-3 col-md-offset-3">			    			
			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
			</div>
									
			<div class="form-group col-xs-3">
			<input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">
			</div>
			</div>
			</form>
		</div>
		
		<!--form code ends-->
		
				
      </div>
      <div class="modal-footer">
        
      </div>
    </div>
  </div>
  </div>
<!-- Modal Ends -->
 
<!-- Modal for View news -->
<div class="modal fade" id="ModalViewNews" tabindex="-1" role="dialog" aria-labelledby="ModalViewNews" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

    <?php include_once('footer.php'); ?>
  </div>
  
 <!------------------------------------------------------------------------Start : Change Password Modal -->	
  <div style="background-color:rgba(0, 0, 0, 0.25); " class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog"  style="max-width:350px !important;">
    
      <!-- Modal content-->
      <div class="modal-content"  >
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" style="color:chocolate; font-weight:bold;" >Change Your Password</h4>
        </div>
        <div class="modal-body" style="color:grey;font-weight:bold;">
					<!------------------ Start :Change Passsword Form -------style="position:absolute;z-index:-15"------->
				<form action="" name="changePassword" id="changePassword" method="post"   >
					<div class="form-group" style="max-width:300px;max-height:60px; margin-bottom:0px !importatnt;" style="position:relative;">
						<label for="password" class="control-label">Current Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;" class="form-control" id="old_psw" placeholder="Type Your Current Password Here." onkeyup="checkInvoice(this.value,'old_psw');validpsw();"  autocomplete="off"  />
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="oldPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="psw_rspns" id="psw_rspns" title="Old Password does not match." required> <br />
					</div>
					<div class="form-group" style="max-width:300px;max-height:60px;margin-bottom:0px !importatnt;">
						<label for="password" class="control-label">New Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;"  class="form-control"  onKeyUp="newPsw();" name="new_psw" id="new_psw" placeholder="Type Your New Passsword Here." autocomplete="off" value="" / >
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="newPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="newPsw_rspns" id="newPsw_rspns" title="New Password must be atleast 8 characters." required> <br />				
					</div>
					<div class="form-group" style="max-width:300px;max-height:60px;margin-bottom:0px !importatnt;">
						<label for="password" class="control-label">Confirm New Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;" class="form-control" name="renew_psw"  id="renew_psw" onkeyUp="renewPsw();btnEnable();" placeholder="Type Your confirm Passsword Here."  autocomplete="off"  / >
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="renewPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="renewPsw_rspns" id="renewPsw_rspns" title="Confirm Password does not match." required> <br />				
					</div>
					<?php 
					if(isset($_POST['change_psw']))
					{
						//echo "<script>$('form#changePassword').submit(function (evt) {   evt.preventDefault();  window.history.back();});</script>"; 
					
					}
					
					?>
					<script>
			
function checkInvoice(str,elementid) {
	str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById(elementid).innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("psw_rspns").value = xmlhttp.responseText;
				validpsw();
            }
        }
        xmlhttp.open("GET","password_check.php?q="+str,true);
        xmlhttp.send();
    }
}

					
					var error_psw = false;
					function  validpsw()
					{
						var x = $("#psw_rspns").val();
						var val1 = $("#old_psw").val();
						if(parseInt(x) == 1){
						//alert("Helo");
							$("span#oldPsw").css("color","blue");
							$("span#oldPsw").text("Success : Current Password is right. Good ! ");
							error_psw = true;
						}
						else if(val1 == "" ){
							$("span#oldPsw").css("color","red");
							$("span#oldPsw").text("Error : Current Password can't be empty. !!");
							error_psw = false;
						}
						else{
							$("span#oldPsw").css("color","red");
							$("span#oldPsw").text("Error : Current Password does not match. !!");
							error_psw = false;
						}
					}
					function  newPsw()							// ---- VALIDATION FOR NEW PASSWORD
					{
						var y = $("#new_psw").val();
						if( y.length > 4 ){
						//alert("Helo");
							$("span#newPsw").css("color","blue");
							$("span#newPsw").text("Success : New Password is right. Good !");
							$("input#newPsw_rspns").val("1") ;
							error_psw = true;
						}
						else if(y == "" ){
							$("span#newPsw").css("color","red");
							$("span#newPsw").text("Error : New Password can't be empty. !!");
							$("input#newPsw_rspns").val("") ;
							error_psw = false;
						}
						else{
							$("span#newPsw").css("color","red");
							$("span#newPsw").text("Error : New Password must be atleast 8 characters !!");
							$("input#newPsw_rspns").val("") ;
							error_psw = false;
						}
					}
					function  renewPsw()							// ---- VALIDATION FOR RENEW PASSWORD
					{
						var z = $("#renew_psw").val();
						var n = $("#new_psw").val();
						if(z == n){
						//alert("Helo");
							$("span#renewPsw").css("color","blue");
							$("span#renewPsw").text("Success : Confirm Password is right. Good ! ");
							$("input#renewPsw_rspns").val("1") ;
							error_psw = true;   // ENABLING BUTTON
							
						}
						else if(z == "" ){
							$("span#renewPsw").css("color","red");
							$("span#renewPsw").text("Error : Confirm Password can't be empty. !!");
							$("input#renewPsw_rspns").val("") ;
							error_psw = false;
						}
						else {
							$("span#renewPsw").css("color","red");
							$("span#renewPsw").text("Error : Confirm Password does not match.");
							$("input#renewPsw_rspns").val("") ;
							error_psw = false;
							
						}
					}
					
					function btnEnable(){
						if( error_psw == false)
						{
							 $('input#change_pswBtn[type="submit"]').attr('disabled','disabled');
						}
						else{
							$('input#change_pswBtn[type="submit"]').removeAttr('disabled');
						}
					}
					
					
					</script>
					<?php 
					if(isset($_POST['change_pswBtn']))
					{
						
						/********************************
						* BEGIN Comapny info update
						********************************/
						$qry_com="update customer set `password` ='".$_POST['new_psw']."' WHERE email ='".$_SESSION['user_id']."' and company='".$_SESSION['company']."' ";
						$rs_user = mysql_query($qry_com, $db);
						 $hour = time() + 3600; 
						$pass = Md5($_POST['new_psw']); 
						 setcookie('id_lock', $pass, $hour); 
						 $_SESSION['id_lock']=$pass;
						echo $rs_user;
						if(isset($rs_user)){echo "<script>alert('New Password has been set successfully !!');window.location='dashboard.php?id=clk1';</script>";}
						else{echo "<script>alert('Something is really wrong here !!');window.location='dashboard.php'; </script>";}
						/********************************
						* END Comapny info update
						********************************/
					
					}

					if(isset($_GET['id']) == 'clk1')
					{
						echo "<script>$('#profileUpdate').click();</script>";
					}
					?>
					<!------------------ End :  Change Passsword Form -------------->
        </div>
		<div class="modal-footer">
					<input type="submit" name="change_pswBtn" id="change_pswBtn" class="btn btn-primary" disabled="disabled" value="Change Password" />
				</form>
          <button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>	
						
<!------------------------------------------------------------------------end : Change Password Modal -->		  
  
  </body>
</html>
<?php
}
?>