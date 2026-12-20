<?php


include_once('chklogin.php');


if ($val==1){
    visited($_SERVER['REMOTE_ADDR'], 'Visited: IVR Settings Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	
  if(isset($_POST['update_ivr'])){
    
    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][0]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][0]."' where ivr_name = '".$_POST['ivr_name'][0]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][0]."','".$_POST['ivr_name'][0]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][1]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][1]."' where ivr_name = '".$_POST['ivr_name'][1]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][1]."','".$_POST['ivr_name'][1]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][2]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][2]."' where ivr_name = '".$_POST['ivr_name'][2]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][2]."','".$_POST['ivr_name'][2]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][3]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][3]."' where ivr_name = '".$_POST['ivr_name'][3]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][3]."','".$_POST['ivr_name'][3]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][4]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][4]."' where ivr_name = '".$_POST['ivr_name'][4]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][4]."','".$_POST['ivr_name'][4]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    $qry_exist = "select id from tbl_ivr_settings where ivr_name = '".$_POST['ivr_name'][5]."' AND company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_settings set ivr_id = '".$_POST['ivr_id'][5]."' where ivr_name = '".$_POST['ivr_name'][5]."' AND company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_settings (ivr_id,ivr_name,company_id) values ('".$_POST['ivr_id'][5]."','".$_POST['ivr_name'][5]."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    print'<script>alert ("Updated Successfully");</script>'; 
    $xyz = 	"ivr_settings.php";
    echo "<script language=javascript>window.location = '$xyz'</script>";

  }

  if(isset($_POST['update_ivr_account'])){
    $qry_exist = "select id from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){
        $qryupdt="update tbl_ivr_acc_setting set acc_activate = '".$_POST['acc_activate']."', acc_type = '".addslashes($_POST['acc_type'])."', deskphone = '".$_POST['deskphone']."', authcode = '".$_POST['authcode']."' where company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
    } else {
        $qryupdt1="insert into tbl_ivr_acc_setting (acc_activate, acc_type, deskphone, authcode, company_id) values ('".$_POST['acc_activate']."', '".addslashes($_POST['acc_type'])."', '".$_POST['deskphone']."', '".$_POST['authcode']."', '".$_SESSION['company_id']."')";
        $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));
    }

    print'<script>alert ("Updated Successfully");</script>'; 
    $xyz = 	"ivr_settings.php";
    echo "<script language=javascript>window.location = '$xyz'</script>";
  }


  // ====
  $sales_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Marketing & Sales' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $sales_id = $info['ivr_id'];
  }

  $account_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Account Book' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $account_id = $info['ivr_id'];
  }

  $service_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Service Desk' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $service_id = $info['ivr_id'];
  }

  $inv_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Inventory & SCM' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $inv_id = $info['ivr_id'];
  }

  $human_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Human Resource' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $human_id = $info['ivr_id'];
  }

  $task_id = "0";
  $qry_exist = "select ivr_id from tbl_ivr_settings where ivr_name = 'Task Force' AND company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $task_id = $info['ivr_id'];
  }

  // IVR Accounts
  $acc_activate="0";
  $deskphone="";
  $authcode = "";
  $acc_type="";
  $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysql_query($qry_exist);
  while($info = mysql_fetch_assoc( $dataExist )){
    $acc_activate = $info['acc_activate'];
    $acc_type = $info['acc_type'];
    $deskphone = $info['deskphone'];
    $authcode = $info['authcode'];
  }

  

  // ====


		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">IVR Settings</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>IVR Settings</h1>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

        <div class="col-md-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> IVR Settings
              </div>
            </div>
            <div class="portlet-body form">	
              <div class="row">
                <div class="col-md-6">
                  <h4 class="col-md-12">API IVR No Settings</h4>
                  <hr class="col-md-11">
                  <form class="horizontal-form" action="ivr_settings.php" method="post">
                      <div class="form-body">
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input min="0" type="number" class="form-control " name="ivr_id[]" value="<?=$sales_id;?>" >
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" readonly name="ivr_name[]" type="text" value="Marketing & Sales" required>
                                  </div>
                                </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input class="form-control " name="ivr_id[]" type="number" min="0" value="<?=$account_id;?>" >
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" readonly name="ivr_name[]" type="text" value="Account Book" required>
                                  </div>
                                </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input class="form-control" min="0" type="number" name="ivr_id[]" value="<?=$service_id;?>" >
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" readonly type="text" name="ivr_name[]" value="Service Desk" readonly >
                                  </div>
                                </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input class="form-control" type="number" name="ivr_id[]" min="0" value="<?=$inv_id;?>" >
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" type="text" name="ivr_name[]" value="Inventory & SCM" required readonly>
                                  </div>
                                </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input class="form-control " type="number" name="ivr_id[]"  min="0" value="<?=$human_id;?>">
                                  </div>
                                </div>
                                <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control " type="text" name="ivr_name[]" value="Human Resource" required readonly>
                                  </div>
                                </div>
                          </div> 
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <input class="form-control" type="number" name="ivr_id[]"  min="0" value="<?=$task_id;?>">
                                  </div>
                                </div>
                                <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" type="text" name="ivr_name[]" value="Task Force" required readonly>
                                  </div>
                                </div>
                          </div>               
                      </div> 
                      <div class="col-md-12">       
                        <input type="hidden" name="p" value="1"/>
                        <button class="btn blue" type="submit" name="update_ivr">Update</button>
                      </div>
                  </form>
                </div>
                <div class="col-md-6">
                  <h4 class="col-md-12">IVR Outgoing Account Settings</h4>
                  <hr class="col-md-11">
                  <form class="horizontal-form" action="ivr_settings.php" method="post">
                      <div class="form-body">
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <b>Account Activation</b>
                                  </div>
                              </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <label><input name="acc_activate" type="radio" value="1" <?php if($acc_activate == '1'){ echo "checked"; } ?>  > Yes </label> &nbsp;&nbsp;&nbsp;
                                    <label><input name="acc_activate" type="radio" value="0" <?php if($acc_activate == '0'){ echo "checked"; } ?> > No </label>
                                  </div>
                              </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <b>Account Type</b>
                                  </div>
                              </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <label><input name="acc_type" type="radio" value="1" <?php if($acc_type == '1'){ echo "checked"; } ?>  > Caller Desk </label> &nbsp;&nbsp;&nbsp;
                                    <label><input name="acc_type" type="radio" value="2" <?php if($acc_type == '2'){ echo "checked"; } ?> > Tata Teleservices </label>
                                  </div>
                              </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <b>Deskphone</b>
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" name="deskphone" type="text" value="<?=$deskphone;?>" >
                                  </div>
                                </div>
                          </div>
                          <div class="row">
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <b>Auth Code</b>
                                  </div>
                                </div>
                              <div class="col-md-8">
                                  <div class="form-group">
                                    <input class="form-control" type="text" name="authcode" value="<?=$authcode;?>" required >
                                  </div>
                                </div>
                          </div>
                                         
                      </div> 
                      <div class="col-md-12">       
                        <input type="hidden" name="p" value="1"/>
                        <button class="btn blue" type="submit" name="update_ivr_account">Update</button>
                      </div>
                  </form>
                </div>
              </div>

              <br>
              <hr>
                
	            <b> <i style="color: blue;" class="fa fa-facebook"></i> Facebook Account Details <a   
    onclick="window.open('facebook_inerigation.php', 
                         'newwindow', 
                         'width=1300,height=1250')" target="_blank" >Click here</a>   </b> 
                  <hr>
        </div>
        </div>
    </div>




                          
                    <!--add user contact form starts here-->
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
       <script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>
