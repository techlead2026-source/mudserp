<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:My Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Change Password</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Change Password</h1>
        </section>
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 col-sm-8 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-key"></i>
                  Change Password
                </div>
                </div>
                <div class="portlet-body form">
                  <form class="horizontal-form" action="" name="changePassword" id="changePassword" method="post">
                    <div class="form-body">
                      <div class="form-group">
                        <label class="control-label">Current Password</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control" id="old_psw" placeholder="Type Your Current Password Here." onkeyup="checkInvoice(this.value,'old_psw');validpsw();" autocomplete="off" type="password">
            
                        </div>
                        <span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="oldPsw"></span>
            <input style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="psw_rspns" id="psw_rspns" title="Old Password does not match." required="" type="text">
                      </div>
                      <div class="form-group">
                        <label class="control-label">New Password</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control" onkeyup="newPsw();" name="new_psw" id="new_psw" placeholder="Type Your New Passsword Here." autocomplete="off" value="" type="password">
            
                        </div>
                        <span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="newPsw"></span>
            <input style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="newPsw_rspns" id="newPsw_rspns" title="New Password must be atleast 8 characters." required="" type="text">    
                      </div>
                      <div class="form-group">
                        <label class="control-label">Conform Password</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control" name="renew_psw" id="renew_psw" onkeyup="renewPsw();btnEnable();" placeholder="Type Your confirm Passsword Here." autocomplete="off" type="password">
            
                        </div>
                        <span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="renewPsw"></span>
            <input style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="renewPsw_rspns" id="renewPsw_rspns" title="Confirm Password does not match." required="" type="text">     
                      </div>
                    </div>
                    <div class="form-actions">
                      <input name="change_pswBtn" id="change_pswBtn" class="btn btn-primary" disabled="disabled" value="Change Password" type="submit">
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
<!----------------------- End : Your page Content ----------------------->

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
</script>
					<script>
					
					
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
						
						$curl = curl_init();
						curl_setopt_array($curl, array(
						CURLOPT_URL => "http://rosapp.mudserp.co.in/admin/muds_user_update.php",
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST', // Use POST method
						CURLOPT_POSTFIELDS => http_build_query(array( // POST data here
						'sno' => $_SESSION['user_sno'],
						'userid' => $_SESSION['user'],
						'level' => $_SESSION['level'],
						'user_status' => 'active',
						'company_id' => $_SESSION['company_id'],
						'password'=> $_POST['new_psw'],
						)),
						CURLOPT_HTTPHEADER => array(
						'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e',
						'Content-Type: application/x-www-form-urlencoded'
						),
						));
						$response = curl_exec($curl);
						// print_r($response);die;
						curl_close($curl);
						
						/********************************
						* BEGIN Comapny info update
						********************************/
						$qry_com="update user set `password` ='".$_POST['new_psw']."' WHERE userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."' ";
						$rs_user = mysql_query($qry_com, $db);
						 $hour = time() + 3600; 
						$pass = Md5($_POST['new_psw']); 
						 setcookie('id_lock', $pass, $hour); 
						 $_SESSION['id_lock']=$pass;
						echo $rs_user;
						if(isset($rs_user)){echo "<script>alert('New Password has been set successfully !!');window.location='change_password.php';</script>";}
						else{echo "<script>alert('Something is really wrong here !!');window.location='change_password.php';</script>";}
						/********************************
						* END Comapny info update
						********************************/
					
					}


					?>
					<!------------------ End :  Change Passsword Form -------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>