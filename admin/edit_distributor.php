<?php
include_once('chklogin.php');
if ($val==1)
    {
	visited($_SERVER['REMOTE_ADDR'], 'Visited: Distributor Management/Edit Distributor Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
if (isset($_POST['submit']))
{
   $xyz = "distributors.php?p=1";
//    --------------------------New Code----------------------------------
        if($_POST['user_status'] == 'Disabled')
        {
            $gp_api="";
            $rdpass = substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyz", 5)), 0, 5);
            $user_password=  $_POST['password'].'-'.$rdpass;
            $user_status = 'Disabled';
            $user_lic_key = '';
            $qry1 = "update user_license_info set status='Unused'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."' and expired_date>=now() ";
            $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
            $query21="update user set $gp_api name='".mysql_real_escape_string($_POST['name'])."',  user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($query21, $db) or die (mysql_error($db));   
            $update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."',distributor_level='".$_POST['distributor_level']."',sales_manager='".$_POST['sales_manager']."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', vat='".mysql_real_escape_string($_POST['vat'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
            $exe_distributor = mysql_query($update_distributor,$db);
            print'<script>alert ("Successfully Distributor status Disabled");</script>'; 
            echo "<script language=javascript>window.location = '$xyz'</script>"; 
        }
        else{
                 $user_password=  $_POST['password']; 
                $user_status = $_POST['user_status'];
                $user_lic_key = $_POST['lic_key'];
                
                if(($user_lic_key !='') && ($_POST['expired_date'] !=''))
                {
                    $qrytrans="select * from user where lic_key='".$_POST['lic_key']."' and user_status!='Disabled' and company='".$_SESSION['company']."'";
                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
                    $num1=  mysql_num_rows($rstrans);
                    if($num1 == 0)
                    {
                          $qrytraqns="select * from user where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
                        $rstraqns = mysql_query($qrytraqns, $db) or die (mysql_error($db)); 
                          while ($rowtran1 = mysql_fetch_array($rstraqns))
                            {
                              $qry1 = "update user_license_info set status='Unused'  where company='".$_SESSION['company']."' and lic_key='".$rowtran1['lic_key']."' and expired_date>=now() ";
                                $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db)); 

                            }   
                         $querqy1="update user set $gp_api name='".mysql_real_escape_string($_POST['name'])."',  user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."', acc_exp='".$_POST['expired_date']."'  where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
                        $rsqryq1 = mysql_query($querqy1,$db) or die(mysql_error($db));
                        $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
                        $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
                        $update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."',distributor_level='".$_POST['distributor_level']."',sales_manager='".$_POST['sales_manager']."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', vat='".mysql_real_escape_string($_POST['vat'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
                        $exe_distributor = mysql_query($update_distributor,$db);

                        print'<script>alert ("successfully Distributors  license Update");</script>'; 
                        echo "<script language=javascript>window.location = '$xyz'</script>"; 
                    }
                    else{
                        if($user_status == 'Disabled')
                        {
                            $query21="update user set $gp_api name='".mysql_real_escape_string($_POST['name'])."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
                            $rstrans = mysql_query($query21, $db) or die (mysql_error($db));   
                            $update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."',distributor_level='".$_POST['distributor_level']."',sales_manager='".$_POST['sales_manager']."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', s_tax='".mysql_real_escape_string($_POST['s_tax'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
                            $exe_distributor = mysql_query($update_distributor,$db);
                             print'<script>alert ("successfully Distributors status Disabled");</script>'; 
                        echo "<script language=javascript>window.location = '$xyz'</script>"; 
                        }
                        else{
                           $query1="update user set $gp_api name='".mysql_real_escape_string($_POST['name'])."',  user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
                        $rstrans = mysql_query($query1, $db) or die (mysql_error($db)); 
                        $update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."',distributor_level='".$_POST['distributor_level']."',sales_manager='".$_POST['sales_manager']."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', s_tax='".mysql_real_escape_string($_POST['s_tax'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
                        $exe_distributor = mysql_query($update_distributor,$db);
                         print'<script>alert ("successfully Distributors  Update");</script>'; 
                        echo "<script language=javascript>window.location = '$xyz'</script>"; 
                        }

                    }

                }
                else{
                   print'<script>alert ("Please Provide the License  Key");</script>';   
                    echo "<script language=javascript>window.location = '$xyz'</script>";    
                }
             }
//    --------------------------New Code----------------------------------
    
// if($_POST['user_status'] == 'Disabled')
//    {
//        $rdpass = substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyz", 5)), 0, 5);
//       $user_password=  $_POST['password'].'-'.$rdpass;
//       $user_status = 'Disabled';
//    }
//    else{
//        $user_password=  $_POST['password']; 
//        $user_status = $_POST['user_status'];
//    }
//$query1="update user set name='".mysql_real_escape_string($_POST['name'])."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',password='".mysql_real_escape_string($user_password)."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//
//$update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."',distributor_level='".$_POST['distributor_level']."',sales_manager='".$_POST['sales_manager']."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', s_tax='".mysql_real_escape_string($_POST['s_tax'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
//$exe_distributor = mysql_query($update_distributor,$db);

visited($_SERVER['REMOTE_ADDR'], 'Visited: Distributor Management/Distributor Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
print'<script>alert ("Updated Successfully");</script>'; 
$xyz = 	"distributors.php?p=".$_POST['p'];
//echo $xyz;
 echo "<script language=javascript>window.location = '$xyz'</script>";  
}
  	 
	    // selecting data from user table start
		$qrytransv="select * from user where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
		$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
		$rowre = mysql_fetch_assoc($rstransv);
		// selecting data from user table end
	  
		// selecting data from distributor table start
		$select_distributor="SELECT * FROM distributors WHERE id='".$_REQUEST['id']."'";
		$rs_distributor = mysql_query($select_distributor, $db) or die (mysql_error($db));
		$row_distributor = mysql_fetch_array($rs_distributor);
		// selecting data from distributor table end
		
		// sales manager dropdown start
		$qrymngr="select * from user where level='user' and company='".$_SESSION['company']."' order by name";
		$rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
		$sales_manager='';
		while($rowmngr = mysql_fetch_assoc($rsmngr))
		  {
			$sales_manager.='<option value="'.$rowmngr['sno'].'">'.$rowmngr['name'].'</option>';
		  }
		// sales manager dropdown end
		
		// distributor level define start
		if($row_distributor['distributor_level']==1)
		{
		$level='Level-1';
		}
		elseif($row_distributor['distributor_level']==2)
		{
		$level='Level-2';
		}
		elseif($row_distributor['distributor_level']==3)
		{
		$level='Level-3';
		}
		// distributor level define end
		
		// Sales Manager Name Select start
		$qry_manager = "SELECT name FROM user WHERE sno='".$row_distributor['sales_manager']."'";
		$rs_manager = mysql_query($qry_manager);
		$row_manager = mysql_fetch_array($rs_manager);
		$manager = $row_manager['name'];
		// Sales Manager Name Select end
      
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
            <li><a href="distributors.php?p=1"><i class="fa fa-user"></i>Distributor Management</a></li>
            <li class="active">update Distributor</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Distributor</h1>
        </section>
        <!-- new section starts here-->
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                  <div>
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Update Distributor
                            </div>
                          </div>
                          <div class="portlet-body form">
			        <form class="horizontal-form" action="edit_distributor.php?p=1" id="addUser" method="post">
                            <div class="form-body">
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Enterprise Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-users"></i>
                                      </span>
                                      <input class="form-control" id="enterprise_name" name="enterprise_name" placeholder="Enter your distributor" type="text" value="<?php echo $row_distributor['enterprise_name']; ?>">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact Person</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="hidden" name="cid" id="cid" class="form-control input-sm" value="<?php echo $rowre['sno'] ?>">
									<input type="hidden" name="p" id="p" class="form-control input-sm" value="<?php echo $_GET['p'] ?>">
									<input type="text" name="name" id="name" class="form-control" placeholder="Contact Person" value="<?php echo $rowre['name']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                      <input type="text" name="mobile" id="mobile" class="form-control" value="<?php echo $rowre['mobile']; ?>" placeholder="Contact No" pattern="[0-9]{10}" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Login ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $rowre['userid']; ?>" placeholder="User ID/Employee Code" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Email ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                      <input type="email" name="email" id="email" class="form-control" value="<?php echo $rowre['email']; ?>" placeholder="Email Address" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                       <input type="text" name="password" id="password" class="form-control" value="<?php echo $rowre['password']; ?>" placeholder="Password" required>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_newpsw"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Distributor Level</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-sitemap"></i>
                                      </span>
                                        <select class="form-control" name="distributor_level" id="distributor_level">
									  <option value="<?php echo $row_distributor['distributor_level']; ?>"><?php echo $level; ?></option>
									  <option value="3">Level-3</option>
									  <option value="2">Level-2</option>
									  <option value="1">Level-1</option>
									  </select>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_distributor_level"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Sales Manager</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <select class="form-control" name="sales_manager" id="sales_manager">
									   <option value="<?php echo $row_distributor['sales_manager']; ?>"><?php echo $manager; ?></option>
									   <?php echo $sales_manager; ?>
									   </select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sales_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
					<!---			<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">VAT</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="VAT" id="vat" name="vat" type="text" value="<?php echo $row_distributor['vat']; ?>">
									</div>
                                  </div>
                                </div>    --->
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">State Code</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="State Code" id="tin" name="tin" type="text" value="<?php echo $row_distributor['tin']; ?>">
									</div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">GSTIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="GSTIN" id="s_tax" name="s_tax" type="text" value="<?php echo $row_distributor['s_tax']; ?>">
									</div>
                                  </div>
                                </div>
                              
                                
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label"> License Key</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" value="<?php echo $rowre['lic_key'] ?>" placeholder="Enter your License Key" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 35px;" id="span_lic_key"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                   
                                    <div class="col-md-3">
                                        <div class="form-group">
                                          <label class="control-label">Expired Date</label>
                                          <div class="input-group">
                                            <span class="input-group-addon">
                                              <i class="fa fa-calendar"></i>
                                            </span>
                                              <input class="form-control" name="expired_date" id="expired_date" readonly="" required="" value="<?php echo  $rowre['acc_exp'];?>" placeholder="Enter your Expired Date" type="text">
                                              <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_expired_date"></span><!---Alredy exists  ! -->
                                          </div>
                                        </div>
                                  </div>
                               <?php 
                                if($rowre['user_status'] != 'Disabled')
                                {
                                    ?>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label class="control-label">Status</label>
                                      <div class="input-group">
                                        <span class="input-group-addon">
                                          <i class="fa fa-edit"></i>
                                        </span>
                                        <select name="user_status" class="form-control"  required>
                                            <option value="<?php echo $rowre['user_status'] ?>"><?php echo $rowre['user_status']; ?></option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                            <option value="Disabled">Disabled</option>
                                        </select> 
                                       <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_manager"></span><!---Alredy exists  ! -->
                                      </div>
                                    </div>
                                  </div>
                                  <?php
                                }
                                else{
                                    echo "<input type='hidden' name='user_status' value='Disabled'>";
                                }
                                ?>
                              <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Address</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-map-marker"></i>
                                      </span>
                                       <textarea class="form-control" placeholder="Address" id="address" name="address"><?php echo $row_distributor['address']; ?></textarea>
									</div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="form-actions left">
                              <button class="btn blue" type="submit" name="submit">Update Distributor</button>
							  <button class="btn default" type="reset">Reset</button>
                            </div>
                          </form>
	
                          </div>
                        </div>
                      </div>




                          
                    <!--add user contact form starts here-->
                  </div>
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      <script type="text/javascript">
//    -------------------------get HSN
function get_lic_key(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
   var o_status = $("#user_status_od").val();
//    alert(pat2+''+pat); 
    $.post('get_lic_key.php', {id:pat}, function(result){    
//        alert(result);
        if(result.sts=='FALSE')
        {
           $('#span_lic_key').show();   
           $('#span_lic_key').text(result.val);   
           $(pat2).val('');
             $("#user_status").val(o_status);  
         
        }  
        else{
            $(pat2).val(result.sts); 
            $('#span_lic_key').hide();   
             $("#user_status").val('Active');  
        } 
           
//            alert('ee'+result); 
        });
}
 </script>
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>
 