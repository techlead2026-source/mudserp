<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {


      if (isset($_POST['submit'])) {
        # code...
$qry_exist = "select * from lead_info where page_id = '".$_POST['page_id']."' and user_id = '".$_SESSION['user_sno']."'    ";
  $dataExist = mysql_query($qry_exist);
  $info1 = mysql_fetch_assoc($dataExist);

  if (empty($info1)) {


        $source_insert = "INSERT INTO facebook_account_details(status,user_id,page_acces_token,client_id,client_secret,page_id,company_id,company,app_id) values('1','".$_SESSION['user_sno']."','".$_POST['Token']."','".$_POST['client_id']."','".$_POST['app_script_id']."','".$_POST['page_id']."','".$_SESSION['company_id']."','".$_SESSION['company']."','".$_POST['app_id']."')";
                          $rs_source_insert = mysql_query($source_insert);
                                  print'<script>alert ("Data Added Successfully");</script>'; 

}else{
        print'<script>alert ("Data Alerady Saved !");</script>'; 

}
                          visited($_SERVER['REMOTE_ADDR'], 'Visited:My Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 
        $xyz =  "facebook_inerigation.php";
        // echo $xyz; 
        echo "<script language=javascript>window.location = '$xyz'</script>";  

      }
   
        
 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Facebook Details</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Facebook Details</h1>
        </section>
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 col-sm-8 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-key"></i>
                  Facebook Details
                </div>
                </div>
                <div class="portlet-body form">
                  <form class="horizontal-form" action="facebook_inerigation.php"  method="post">
                    <div class="form-body">

                      <div class="form-group">
                        <label class="control-label">App Id <a href="https://developers.facebook.com/apps/?show_reminder=true">Click here show page id</a> </label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control" id="app_id" name="app_id" placeholder="Type Your App Id."  autocomplete="off" type="text">
            
                        </div>

                      </div>
                      <div class="form-group">
                        <label class="control-label">App Script ID</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control"  name="app_script_id" id="app_script_id" placeholder="Type Your App Script ID Here." autocomplete="off" value="" type="text">
            
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label">User  ID <a href="https://developers.facebook.com/tools/explorer/">Click Here Show User id</a>  </label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control"  name="client_id" id="client_id" placeholder="Type Your User  ID Here." autocomplete="off" value="" type="text">
            
                        </div>
                      </div>


                          <div class="form-group">
                        <label class="control-label">Page ID</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                          </span>
                          <input style="font-weight:normal;font-size:12px;" class="form-control"  name="page_id" id="page_id" placeholder="Type Your App Script ID Here." autocomplete="off" value="" type="text">
            
                        </div>
                      </div>

                    </div>


                    <div class="form-actions">
                      <input name="submit" id="submit" class="btn btn-primary"  value="Submit" type="submit">
                    </div>
                  </form>
                </div>
              </div>
            </div>


             <div class="col-md-12 col-sm-8 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-key"></i>
                  Facebook Details
                </div>
                </div>
                <div class="portlet-body form">
                 <table class="table">
                   <tr>
                     <th >Sno</th>
                     <th >App ID</th>
                     <th >Script ID</th>
                     <th >User ID</th>
                     <th >Page ID</th>
                     <th>Days Left </th>
                     <th >Action</th>
                   </tr>
                   <?php 

                   $qry_exist = "select * from facebook_account_details   ";

                   echo $qry_exist;
  $dataExist = mysql_query($qry_exist);
  // print_r($win32_query_service_status(servicename)xist);
  $sno = 0;
  while ($info1 = mysql_fetch_assoc($dataExist)) {
  $sno++;

    ?>
                   <tr>

                     <td style="width: 50px;"><?php echo $sno; ?></td>
                     <td style="width: 50px;" > <input type="" name="" id="app_id" readonly="" value="<?php echo $info1['app_id'] ?>" > </td>
                     <td style="width: 50px;"><?php echo $info1['client_secret'] ?></td>
                     <td style="width: 50px;"><?php echo $info1['client_id'] ?></td>
                     <td style="width: 50px;"><?php echo $info1['page_id'] ?></td>
                     <?php include_once('facebook.php'); ?>

                     <?php
                     $expire_date = $info1['token_genrate_date'];
                    $cruent_time = date('Y-m-d H:m:s');
                    $date1 = new DateTime($expire_date);
                    $date2 = new DateTime($cruent_time);
                    $interval = $date1->diff($date2);
                      if ($info1['page_acces_token']) {
                       echo '<td style="width: 50px;"> '.$interval->format('%a days ').' Left  ';
                        ?>

                        <?php 
                     }else{
                      ?>

                     <td style="width: 50px;"><button class="btn btn-primary" onclick="myFacebookLogin(<?php echo $info1['page_id']; ?>,'<?php echo $info1['client_secret'] ?>',<?php echo $info1['app_id']; ?>)">Click Me</button></td>

                   <?php } ?>
                     <td style="width: 50px;"><button class="btn btn-danger">Delete</button></td>
                     
                   </tr>

                 <?php } ?>
                 </table>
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
          function  newPsw()              // ---- VALIDATION FOR NEW PASSWORD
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
          function  renewPsw()              // ---- VALIDATION FOR RENEW PASSWORD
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