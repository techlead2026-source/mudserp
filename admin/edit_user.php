<?php


include_once('chklogin.php');

 
if ($val==1)
    {

		//visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Edit User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Edit User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	 	 
	
      
//	$xyz = 	"users.php?id=".$_POST['cid']."&p=".$_POST['p'];
	
	
	if(!empty($_POST['return'])){
	$xyz = "users.php?" . $_POST['return'];
} else {
    $xyz = "edit_user.php?id=" . $_POST['cid'] . "&p=1";
}


//	$xyz = 	"users.php?p=".$_POST['p'];
/*
$qrymngr="select * from user where company='".$_SESSION['company']."'";
      $rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
      $mngr='';
	  while($rowmngr = mysql_fetch_assoc($rsmngr))
      {
          $mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
	  }
*/	  
	  	 
	
//          ------------------------

include_once('user_sync_function.php');

if (isset($_POST['submit'])) {
	
	 $update_user_qry= "update user set user_status='$user_status' where userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'"; 
	mysql_query($update_user_qry,$db);
	
	
	
	
	
	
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
    'sno' => $_POST['cid'],
    'userid' => $_POST['userid'],
    'level' => $_POST['level'],
    'user_status' => $_POST['user_status'],
    'company_id' => $_SESSION['company_id'],
	'password'=> $_POST['password'],
  )),
  CURLOPT_HTTPHEADER => array(
    'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e',
    'Content-Type: application/x-www-form-urlencoded'
  ),
));
$response = curl_exec($curl);
 curl_close($curl);

// $response = json_decode($response, true);
// print_r($response); die;


  // Get Licence Expiry Date-
  $expired_date_live = date('Y-m-d');
  $qryExpDate="select expired_date from user_license_info where lic_key='".$_POST['lic_key']."' and company='".$_SESSION['company']."'";
  $qryExpDates = mysql_query($qryExpDate, $db) or die (mysql_error($db)); 
  while ($rowExp = mysql_fetch_array($qryExpDates)){
    $expired_date_live = $rowExp['expired_date']; 
  }

  // Update Employee Department
  $querqyEmp="update employee set department = '".$_POST['department']."'  where eid='".$_POST['userid']."' ";
  $querqyEmp = mysql_query($querqyEmp,$db) or die(mysql_error($db));
  
  
    $querqydisplay="update user set display_username='".mysql_real_escape_string($_POST['display_username'])."' where sno='".$_POST['cid']."' ";
 mysql_query($querqydisplay,$db) or die(mysql_error($db));


  $gp_api = "apikey ='".$_POST['missedcall_key']."' , ivrid='".$_POST['missedcall_key']."' ,";
  if($_POST['user_status'] == 'Disabled'){
    $rdpass = substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyz", 5)), 0, 5);
    $user_password=  $_POST['password'].'-'.$rdpass;
    $user_status = 'Disabled';
    $user_lic_key = '';
    $qry1 = "update user_license_info set status='Unused'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."' and expired_date>=now() ";
    $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
    $query21="update user set $gp_api reporting_level='".mysql_real_escape_string($_POST['manager_level'])."', name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,ivr_mobile = '".mysql_real_escape_string($_POST['ivr_mobile'])."',email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."', department = '".$_POST['department']."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($query21, $db) or die (mysql_error($db));   
    print'<script>alert ("successfully user status Disabled");</script>'; 
    echo "<script language=javascript>window.location = '$xyz'</script>"; 
  } else {
	  
	 // echo "hello"; die;
    $user_password=  $_POST['password']; 
    $user_status = $_POST['user_status'];
    $user_lic_key = $_POST['lic_key']; 


//new development for update status only 

	  
                
    if(($user_lic_key !='') && ($_POST['expired_date'] !='')) {
      $qrytrans="select * from user where lic_key='".$_POST['lic_key']."' and user_status!='Disabled' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
      $num1=  mysql_num_rows($rstrans);
      if($num1 == 0){
        $qrytraqns="select * from user where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
        $rstraqns = mysql_query($qrytraqns, $db) or die (mysql_error($db)); 
        while ($rowtran1 = mysql_fetch_array($rstraqns)){
          $qry1 = "update user_license_info set status='Unused'  where company='".$_SESSION['company']."' and lic_key='".$rowtran1['lic_key']."' and expired_date>=now() ";
          $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db)); 
        }   
        $querqy1="update user set $gp_api reporting_level='".mysql_real_escape_string($_POST['manager_level'])."',  emp_post='".mysql_real_escape_string($_POST['emp_post'])."', name='".mysql_real_escape_string($_POST['name'])."', missedcall_number='".mysql_real_escape_string($_POST['missedcall_number'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,ivr_mobile = '".mysql_real_escape_string($_POST['ivr_mobile'])."',email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."', acc_exp='".$expired_date_live."', department = '".$_POST['department']."' ,user_managment = '".$_POST['user_managment']."'  where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
        $rsqryq1 = mysql_query($querqy1,$db) or die(mysql_error($db));
        $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
        $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
      
        print'<script>alert ("successfully user  license Update");</script>'; 
        echo "<script language=javascript>window.location = '$xyz'</script>"; 
      } else {
        if($user_status == 'Disabled'){
          $query21="update user set $gp_api reporting_level='".mysql_real_escape_string($_POST['manager_level'])."',  emp_post='".mysql_real_escape_string($_POST['emp_post'])."', name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,ivr_mobile = '".mysql_real_escape_string($_POST['ivr_mobile'])."',missedcall_number='".mysql_real_escape_string($_POST['missedcall_number'])."',email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$user_lic_key."', department = '".$_POST['department']."' ,user_managment='".$_POST['user_managment']."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
          $rstrans = mysql_query($query21, $db) or die (mysql_error($db));   

          print'<script>alert ("successfully user status Disabled");</script>'; 
          echo "<script language=javascript>window.location = '$xyz'</script>"; 
        } else {
			
           $query1="update user set $gp_api reporting_level='".mysql_real_escape_string($_POST['manager_level'])."', emp_post='".mysql_real_escape_string($_POST['emp_post'])."', name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', missedcall_number='".mysql_real_escape_string($_POST['missedcall_number'])."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,ivr_mobile = '".mysql_real_escape_string($_POST['ivr_mobile'])."',email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', department = '".$_POST['department']."', user_managment='".$_POST['user_managment']."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
		  
		
          $rstrans = mysql_query($query1, $db) or die (mysql_error($db));  
          print'<script>alert ("successfully user  Update");</script>'; 
          echo "<script language=javascript>window.location = '$xyz'</script>"; 
        }

      }

    } else {
      print'<script>alert ("Please Provide the License  Key");</script>';   
      echo "<script language=javascript>window.location = '$xyz'</script>";    
    }
  }
        
//	if($_POST['level']=='user')
//        {
////            -------------------New Code
//            $e_date = $_POST['expired_date'];	
//             $qrytrans="select * from user_license_info where lic_key='".$_POST['lic_key']."' and expired_date='".$e_date."' and status='Unused' and company='".$_SESSION['company']."'";
//            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
//            $num=  mysql_num_rows($rstrans);
//            if ($num==1)
//            {
//                $qrytrans="select * from user where lic_key='".$_POST['lic_key']."' and user_status!='Disabled' and company='".$_SESSION['company']."'";
//                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
//                $num1=  mysql_num_rows($rstrans);
//                if($num1 == 0)
//                {
//                    $query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$_POST['lic_key']."', e_date='".$_POST['expired_date']."'  where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//                   
//                    $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
//                    $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
//			
//               
//                    print'<script>alert ("successfully user  license Update");</script>'; 
//                    echo "<script language=javascript>window.location = '$xyz'</script>";  
//                }
//                else{
//                   print'<script>alert ("Userid already Used");</script>'; 
//                   echo "<script language=javascript>window.location = '$xyz'</script>";  
//                }
//            }
//            else{
//                 print'<script>alert ("Userid already exists/Not Matched");</script>';   
//                 echo "<script language=javascript>window.location = '$xyz'</script>";  
//            }
////            -------------------New Code
//           // $query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($_POST['password'])."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//           
//         
//   
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
//    print'<script>alert ("Updated Successfully");</script>'; 
//
////echo $xyz;
// echo "<script language=javascript>window.location = '$xyz'</script>";  
//        }
//        else
//        {
//    $qrytransv1="select * from user where level='admin_right' and company='".$_SESSION['company']."'";
//      $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
//      $rowre1 = mysql_num_rows($rstransv1);
//    if($rowre1==0)
//   {
//        $e_date = $_POST['expired_date'];	
//             $qrytrans="select * from user_license_info where lic_key='".$_POST['lic_key']."' and expired_date='".$e_date."' and status='Unused' and company='".$_SESSION['company']."'";
//            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
//            $num=  mysql_num_rows($rstrans);
//            if ($num==1)
//            {
//                 $qrytrans="select * from user where lic_key='".$_POST['lic_key']."' and user_status!='Disabled' and company='".$_SESSION['company']."'";
//                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
//                $num1=  mysql_num_rows($rstrans);
//                if($num1 == 0)
//                {
//                    $query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."', lic_key='".$_POST['lic_key']."', e_date='".$_POST['expired_date']."'  where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//                   
//                    $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
//                    $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
//			
//               
//                    print'<script>alert ("successfully user  license Update");</script>'; 
//                    echo "<script language=javascript>window.location = '$xyz'</script>";  
//                }
//                else{
//                   print'<script>alert ("Userid already Used");</script>'; 
//                   echo "<script language=javascript>window.location = '$xyz'</script>";  
//                }
//            }
//            else{
//                 print'<script>alert ("Userid already exists/Not Matched");</script>';   
//                 echo "<script language=javascript>window.location = '$xyz'</script>";  
//            }
////            -------------------New Code
//           // $query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($_POST['password'])."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//           
//         
//   
//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
//    print'<script>alert ("Updated Successfully");</script>'; 
//
////echo $xyz;
// echo "<script language=javascript>window.location = '$xyz'</script>";  
//   }
//  
//// $query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($_POST['password'])."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//        
////$query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', user_status='".$user_status."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($user_password)."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
//        
////$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//
////    print'<script>alert ("Updated Successfully");</script>'; 
////$xyz = 	"users.php?p=".$_POST['p'];
////echo $xyz;
//// echo "<script language=javascript>window.location = '$xyz'</script>"; 
//  /*
//  }
//  else{
//      print'<script>alert ("Sorry, Can not give Admin Rights to more than one User");history.back();</script>'; 
//  }
//  */
//        }


 /*
    |--------------------------------------------------------------------------
    | GET USER SNO AFTER UPDATE
    |--------------------------------------------------------------------------
    */

    $qry_user_sync = "
        SELECT sno
        FROM user
        WHERE userid = '".mysql_real_escape_string($_POST['userid'])."'
          AND company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
        LIMIT 1
    ";

    $rs_user_sync = mysql_query($qry_user_sync, $db)
        or die(mysql_error($db));

    if (mysql_num_rows($rs_user_sync) > 0)
    {
        $row_user_sync = mysql_fetch_assoc($rs_user_sync);

        $source_user_id = (int)$row_user_sync['sno'];

        sync_users_to_ns9($source_user_id);
    }
	
}

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
           $qrytransv="select * from user where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
//      print_r($rowre);
      if($rowre['level']=='admin_right')
      {
          $level='Admin';
      }
      elseif ($rowre['level']=='user') {
          $level='User';
  	  }
 ?>

<!----------------------- Start : Your page Content ----------------------->
 <script>
function selectManager(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("manager").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","select_manager.php?q="+str,true);
        xmlhttp.send();
    }
	
}
</script>
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="users.php?p=1"><i class="fa fa-user"></i>User Management</a></li>
            <li class="active">update User</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update User</h1>
        </section>
        <!-- new section starts here-->
          <section class="user-tab">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <ul class="nav nav-tabs">
                    <li class="active"><a href="users.php?p=1">List User</a></li>
                    <!--<li><a data-toggle="tab" href="#adduser">Add User</a></li>-->
                  </ul>
                </div>
              </div>
            </div>
          </section>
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
                              <i class="fa fa-user"></i> Update User
                            </div>
                          </div>
                          <div class="portlet-body form">
			<?php 				  
			visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

			//--- 
			//$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
			//$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
			//$rowre = mysql_fetch_assoc($rstransv);
			//echo $rowre['user_no'];
		  
			 
			$qrymngr="select * from user where (manager='".$rowre['name']."' or userid='".$_SESSION['user_id']."') and company='".$_SESSION['company']."' order by name";
			$rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
			$mngr='';
			while($rowmngr = mysql_fetch_assoc($rsmngr))
			  {
				$mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
			  }
	 
			$qrytransv1="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
			$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
			$rowre1 = mysql_num_rows($rstransv1);
			//print_r($rowre1);
		  
		  
					
			
	         ?>
						  
                          <form class="horizontal-form" action="edit_user.php?id=<?php echo $_GET['id']; ?>&p=1" id="addUser" method="post">
						  <input type="hidden" name="return" value="<?php echo htmlspecialchars($_GET['return']); ?>">
                            <div class="form-body">
                              <div class="row">
							  
							  	   <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Display User/Employee Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
									<input type="text" name="display_username" id="display_username" class="form-control" placeholder="User/Employee Name" value="<?php echo $rowre['display_username']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								
                                <div class="col-md-3">
                                  <div class="form-group">
                                   <label class="control-label">User/Employee Name(Non-Editable)</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="hidden" name="cid" id="cid" class="form-control input-sm" value="<?php echo $rowre['sno'] ?>">
									<input type="hidden" name="p" id="p" class="form-control input-sm" value="<?php echo $_GET['p'] ?>">
									<input type="text" name="name" id="name" class="form-control" readonly="true" placeholder="User/Employee Name" value="<?php echo $rowre['name']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Employee Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                      <input type="text" name="mobile" id="mobile" class="form-control" value="<?php echo $rowre['mobile']; ?>" placeholder="Contact No" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								  <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">IVR Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
									  
									  
                                      <input
										type="text"
										name="ivr_mobile"
										id="ivr_mobile"
										class="form-control"
										value="<?php echo htmlspecialchars($rowre['ivr_mobile']); ?>"
										placeholder="Enter 10 Digit Contact No"
										maxlength="10"
										inputmode="numeric"
										pattern="[0-9]{10}"
										title="Please enter a valid 10-digit mobile number"
										oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
									  
									  
									  
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								
                              </div>
                              <div class="row">
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">User ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $rowre['userid']; ?>" placeholder="User ID/Employee Code" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                  <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Designation</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                       <input type="text" name="emp_post"  class="form-control" value="<?php echo $rowre['emp_post']; ?>" placeholder="Post" required>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Email Address</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                      <input type="email" name="email" id="email" class="form-control" value="<?php echo $rowre['email']; ?>" placeholder="Email Address" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Department </label>
                                      <div class="input-group">
                                          <span class="input-group-addon">
                                              <i class="fa fa-edit"></i>
                                          </span>
                                          <select class="form-control" name="department" id="department">
                                              <option value="<?=$rowre['department'];?>"><?=$rowre['department'];?></option>
                                             <?php echo department_list($db,$_SESSION['company_id']); ?>
                                          </select>
                                          <!--<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_department"></span>-Alredy exists  ! -->
                                      </div>
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Reporting Level</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-edit"></i>
                                      </span>
                                      <select name="manager_level" id="manager_level" class="form-control" placeholder="Reporting Manager Name" onchange="selectManager(this.value)" required>
										<option vlaue="">Reporting Level</option>
										<option value="4">Level-4</option>
										<option value="3">Level-3</option>
										<option value="2">Level-2</option>
										</select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_level"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Reporting Manager Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-edit"></i>
                                      </span>
                                      <select name="manager" id="manager" class="form-control"  placeholder="Reporting Manager Name" required>
										<option><?php echo $rowre['manager']; ?></option>
										</select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-3">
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
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Rights</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-edit"></i>
                                      </span>
                                      <select name="level" class="form-control"  required>
										<option value="<?php echo $rowre['level'] ?>"><?php echo $level; ?></option>
                                                                                <option value="admin_right">Admin</option>
                                                                                <option value="user">User</option>
										</select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Missed Call No.</label>
                                    <div class="input-group">
                                    <span class="input-group-addon">
                                      <i class="fa fa-phone"></i>
                                    </span>
                                       <input class="form-control" name="missedcall_number"  value="<?php echo $rowre['missedcall_number'] ?>" placeholder="Enter your Missed Number" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 35px;" id="span_missedcall_number"></span><!---Alredy exists  ! -->
                                     </div>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label">Missed Call Alert API Code</label>
                                    <div class="input-group">
                                    <span class="input-group-addon">
                                      <i class="fa fa-key"></i>
                                    </span>
                                       <input class="form-control" id="missedcall_key" name="missedcall_key"  value="<?php echo $rowre['apikey'] ?>" placeholder="Enter your Missed Call API Key" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 35px;" id="span_missedcall_key"></span><!---Alredy exists  ! -->
                                     </div>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="control-label"> License Key
                                    <?php
                                    $exDate = $rowre['acc_exp'];
                                    $days_ago = date('Y-m-d', strtotime('-4 days', strtotime($exDate)));
                                    $tdyDate = date('Y-m-d');
                                    ?>
                                    </label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                      <?php if($tdyDate > $days_ago){ ?>
                                        <select class="form-control" name="lic_key" id="lic_key" data-id="expired_date" required="" onchange="get_lic_key(this.value);" >
                                            <?php
                                            if($rowre['lic_key']){
                                                echo "<option value='".$rowre['lic_key']."'>'".$rowre['lic_key']."'</option>";
                                            }
                                            ?>
                                            <?php echo licenses_list($db,$_SESSION['company']);?>
                                      </select>
                                      <?php } else { ?>
                                        <input type="text" name="lic_key" class="form-control" readonly value="<?=$rowre['lic_key'];?>">
                                      <?php } ?>
                                        
                                    <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                          id="span_lic_key"></span> 
                                    </div>
<!--                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" value="<?php echo $rowre['lic_key'] ?>" placeholder="Enter your License Key" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 35px;" id="span_lic_key"></span>-Alredy exists  ! 
                                    </div>-->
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
                                  <div class="col-md-3">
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
                                    echo "<input type='hidden' name='user_status' id='user_status' value='Disabled'>";
                                    echo "<input type='hidden'  id='user_status_od' value='Disabled'>";
                                }
                                ?>

                                 <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">User Management Access permission</label>
                                      <div class="input-group">
                                        <span class="input-group-addon">
                                          <i class="fa fa-edit"></i>
                                        </span>
                                        <select name="user_managment" class="form-control"  required>
                                      
                                            <option value="Active" <?php if($rowre['user_managment']=='Active'){echo 'selected';}?>>No</option>
                                            <option value="Inactive" <?php if($rowre['user_managment']=='Inactive'){echo 'selected';}?>>Yes</option>
                                        </select> 
                                       <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_manager"></span><!---Alredy exists  ! -->
                                      </div>
                                    </div>
                                  </div>
                               
                              </div>
                            </div>
                            <div class="form-actions left">
                              
                              <button class="btn blue" type="submit" name="submit">Update User</button>
							  <button class="btn default" type="button">Reset</button>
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
//   var pat = $(obj).val();
   var pat=document.getElementById("lic_key").value; 
//   var pat2 = '#'+$(obj).data('id');
   var pat2 = 'expired_date'; //.data('id');
//    alert(pat2+''+pat);
    $.post('get_lic_key.php', {id:pat}, function(result){    
        if(result.sts=='FALSE')
        {
           $('#span_lic_key').show();   
           $('#span_lic_key').text(result.val);   
//           $(pat2).val('');  
           $('#expired_date').val('');  
        }  
        else{
//            $(pat2).val(result.sts); 
            $('#expired_date').val(result.sts); 
            $('#span_lic_key').hide();   
        } 
           
//            alert('ee'+result); 
        });
}
function get_lic_key1(obj)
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
 