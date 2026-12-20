<?php
include_once('chklogin.php');
if ($val==1)
{
	 $qry_name = "SELECT * FROM user 
             WHERE user_managment = 'Active' 
             AND sno = '".$_SESSION['user_sno']."'";

$rs_name = mysqli_query($conn, $qry_name);

if(mysqli_num_rows($rs_name) > 0){

    if(!empty($_SERVER['HTTP_REFERER'])){
        header("Location: ".$_SERVER['HTTP_REFERER']);
    } else {
        header("Location: index.php"); 
    }
    exit();
}
			  
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    /*
    $qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $cat='<option value="" > Select any category</option>';
    while($rowcat = mysql_fetch_assoc($rscat))
    {
      $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
    }
    */
    //===========================Close===============================// 
    
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    
    //===========================Close===============================// 
    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
    //============================Close===============================// 
    //        -------------SMS Function------------------
	
	
include_once('user_sync_function.php');
include_once('employee_sync_function.php');







    function sendsms($number,$msg)
    {
        global $sms_api;
        $api=$sms_api;//set your api here
        //echo $api."<br>";
        //$domain="smsby2.in";//set your domain here
        global $userid;
        $username=$userid;//set your username here
        //echo $username."<br>";
        global $pswd;
        $password=$pswd;//set your password here
        //echo $password."<br>";
        //$route="T";//set your route here
        global $senderid;
        $sender=$senderid;//set your sender id here
        //echo $sender."<br>";

        $number = urlencode($number);
        //echo $number."<br>";
        $msg = urlencode($msg);
        //echo $msg."<br>";

        $api = str_replace("[@username]",$username,$api);
        //echo $api."<br>";
        $api = str_replace("[@password]",$password,$api);
        //echo $api."<br>";
        $api = str_replace("[@sender]",$sender,$api);
        //echo $api."<br>";
        $api = str_replace("[@number]",$number,$api);
        //echo $api."<br>";
        $api = str_replace("[@msg]",$msg,$api);

        $url=$api;
        $aa=file_get_contents($url);
    }
    //        -------------------------------
    // for updating status to onactive if employee status changed to resigned or terminated
	
	
       // $qrytra="select distinct(eid)
       // from employee where (status='Terminated' OR status='Resigned') and  company='".$_SESSION['company']."'";
       // $rstr = mysql_query($qrytra) or die (mysql_error($db));
        // while($rst = mysql_fetch_assoc($rstr)){

           // $qry1="update user set user_status='inactive'  where company='".$_SESSION['company']."' and userid='".$rst[eid]."' ";
           // $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));

        // }  
		  
		
        // $qrytra="select distinct(eid)
       // from employee where (status='Confirmed' OR status='Probabation' or status='Trainee') and  company='".$_SESSION['company']."'";
       // $rstr = mysql_query($qrytra) or die (mysql_error($db));
        // while($rst = mysql_fetch_assoc($rstr)){
       
           // $qry1="update user set user_status='active'  where company='".$_SESSION['company']."' and userid='".$rst[eid]."' ";
           // $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));

        // }  

		
    if (isset($_POST['submit_department']))
    {
        $qry_chk="select name from department where company_id='".$_SESSION['company_id']."' and name='".$_POST['new_department']."'";
        $rs_chk=mysql_query($qry_chk, $db) or die (mysql_error($db));
        $row_chk=mysql_num_rows($rs_chk);
        if($row_chk==0)
        {
            $query_dpt="insert into department (name,company_id) values ('".mysql_real_escape_string($_POST['new_department'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
            $rs_dpt = mysql_query($query_dpt, $db) or die (mysql_error($db)); 
        }
        else{
            echo "<script>alert('This Department is already added');</script>";
        }
    }

    if (isset($_POST['newuser'])){

        // Get Licence Expiry Date-
        $expired_date_live = date('Y-m-d');
        $qryExpDate="select expired_date from user_license_info where lic_key='".$_POST['lic_key']."' and company='".$_SESSION['company']."'";
        $qryExpDates = mysql_query($qryExpDate, $db) or die (mysql_error($db)); 
        while ($rowExp = mysql_fetch_array($qryExpDates)){
            $expired_date_live = $rowExp['expired_date']; 
        }

        $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv);
        
        //echo $rowre['user_no'];
        $phonenumber='';
        //-------------- FINDING USERID DUPLICACY -----------------------------
        //$queryck="select * from user where company_id='".$_SESSION['company_id']."' and (userid= '".$_POST['userid']."' or name='".$_POST['username']."')";
        $queryck="select * from user where  (userid= '".$_POST['userid']."' or name='".$_POST['username']."') AND company='".$_SESSION['company']."'";
        $rsck = mysql_query($queryck, $db) or die (mysql_error($db));
        $num=  mysql_num_rows($rsck);
        if($num==0)
        {
            $phonenumber = $_POST['contact'];
            $s_date = date('Y-m-d');
            //$e_date = date('Y-m-d', strtotime('+1 year', strtotime($s_date)));     
            $e_date = $expired_date_live;   
            $qrytrans="select * from user_license_info where lic_key='".$_POST['lic_key']."' and expired_date='".$e_date."' and status='Unused' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            $num=  mysql_num_rows($rstrans);
            if ($num==1)
            {    
                $query1="insert into user (name,display_username,emp_post,userid,reporting_level,lic_key,department, password,level,company,company_id,mobile,email,manager,account,lead, task_m,support,work,hr,s_date,e_date,acc_exp, product_type,ivr_mobile) 
                values ('".mysql_real_escape_string($_POST['username'])."','".mysql_real_escape_string($_POST['username'])."','".$_POST['emp_post']."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['manager_level'])."','".mysql_real_escape_string($_POST['lic_key'])."','".mysql_real_escape_string($_POST['department'])."','".mysql_real_escape_string($_POST['newpsw'])."','user' ,'".mysql_real_escape_string($_SESSION['company'])."','".$rowre['company_id']."','".$_POST['contact']."','".$_POST['useremail']."','".$_POST['manager']."','".$rowre['account']."','".$rowre['lead']."', '".$rowre['task_m']."','".$rowre['support']."','".$rowre['work']."','".$rowre['hr']."','".$s_date."','".$e_date."','".$e_date."', '".$rowre['product_type']."','".$_POST['ivr_mobile']."')";
                $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
				
				$source_user_id = mysql_insert_id($db);
					sync_users_to_ns9($source_user_id);
				
				//========================== Store user in ROS app =============================//
				
					$url = "http://rosapp.mudserp.co.in/admin/muds_user_create.php"; // change to your actual target URL

					$postData = [
						'username' => $_POST['username'],
						'emp_post' => $_POST['emp_post'],
						'userid' => $_POST['userid'],
						'manager_level' => $_POST['manager_level'],
						'lic_key' => $_POST['lic_key'],
						'department' => $_POST['department'],
						'newpsw' => $_POST['newpsw'],
						'company' => $_SESSION['company'],
						'company_id' => $rowre['company_id'],
						'contact' => $_POST['contact'],
						'useremail' => $_POST['useremail'],
						'manager' => $_POST['manager'],
						'account' => $rowre['account'],
						'lead' => $rowre['lead'],
						'task_m' => $rowre['task_m'],
						'support' => $rowre['support'],
						'work' => $rowre['work'],
						'hr' => $rowre['hr'],
						's_date' => $s_date,
						'e_date' => $e_date,
						'acc_exp' => $e_date,
						'product_type' => $rowre['product_type']
					];

					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
					curl_setopt($ch, CURLOPT_POST, true);

					$response = curl_exec($ch);

					if (curl_errno($ch)) {
						// echo 'Curl error: ' . curl_error($ch);
					} else {
						// echo 'Response from server: ' . $response;  
					}
					curl_close($ch);

				//========================== Store user in ROS app =============================//
				
				
                //  ======================
                $queryck="select * from employee where eid= '".$_POST['userid']."' and company='".$_SESSION['company']."'";
                $rstrans = $conn->query($queryck);
                $num=  $rstrans->num_rows;
                if($num == 0){      
                    $qrytrans="INSERT INTO employee (p_type,designation,name,full_name,email,status,report_to,contact,eid,department,company) "
                            . "VALUES ('".$_POST['p_type']."','".$_POST['emp_post']."','".mysql_real_escape_string($_POST['username'])."','".$_POST['username']."','".$_POST['useremail']."','".$_POST['p_type']."',"
                            . "'".$_POST['manager']."','".$_POST['contact']."','".$_POST['userid']."','".$_POST['department']."','".$_SESSION['company']."') ";
                    $restrans = $conn->query($qrytrans);
					
					$source_employee_id = $conn->insert_id;
					sync_employee_to_ns9($source_employee_id);
                }
                
                //  ======================
                $qry1 = "update user_license_info set status='Used'  where company='".$_SESSION['company']."' and lic_key='".$_POST['lic_key']."'";
                $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
            
                if($phonenumber!='')
                {
                    $qryuser="select * from user where level='admin' and company='".$_SESSION['company']."'";
                    $rsuser = mysql_query($qryuser, $db) or die (mysql_error($db));
                    $rowuser = mysql_fetch_assoc($rsuser);
                    $senderid = $rowuser['ivr_sndr'];
                    $qry_api="SELECT partners.sms_api as api,partners.sms_userid as userid,partners.sms_password as password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
                        //echo $qry_api;

                    $rs_api=mysql_query($qry_api,$db);
                    $row_api=mysql_fetch_assoc($rs_api);
                    $sms_api=$row_api['api'];
                    //                                echo $sms_api;
                    $userid=$row_api['userid'];
                    $pswd=$row_api['password'];
                    $message = "Hey, Welcome to Goodpick BORG, Your User ".$_POST['userid']." & Passwprd-".$_POST['newpsw'].". Do not share your pwd to anyone to avoid misuse of your account. Thanks"; 
                    //   sendsms($number,$msg,$userid,$pswd,$sms_api,$senderid);   
                    sendsms($phonenumber,$message);
                    $error35="doneww";
                } 
                if($rstrans)
                {
                    visited($_SERVER['REMOTE_ADDR'], 'Visited:User Management/Add User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
                    //                        $error = 2 ;
                    print'<script>alert ("This User added successfully");</script>'; 
                    echo "<script language=javascript>window.location = 'users.php?p=1'</script>";
                } 
                else{
                    print'<script>alert ("Userid Not Add Some Error");</script>'; 
                    echo "<script language=javascript>window.location = 'users.php?p=1'</script>";
                }
            }
            else
            { 
                print'<script>alert ("License Key already Used/Expired");</script>';   
                echo "<script language=javascript>window.location = 'users.php?p=1'</script>";
            }
        }
        else{
            echo "<script>alert('Userid or User Name already exists');</script>";
            echo "<script language=javascript>window.location = 'users.php?p=1'</script>";
        }
    }
 ?>

<!----------------------- Start : Your page Content ----------------------->
<script type="text/javascript">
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
        xmlhttp.open("GET", "select_manager.php?q=" + str, true);
        xmlhttp.send();
    }

}
</script>
<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">User Management</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>User Management</h1>
        <!-- <ul class="nav navbar-nav navbar-right">
  
            <li>
                <form class="form-inline" method='get' action='users.php?p=1' style="float:right; padding-right:30px;">
                    <div class="form-group">
                        <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;"
                            placeholder="Search by Keyword">
                        <input type="hidden" name="p" value="1">
                    </div>
                    <div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                </form>
            </li>
           
        </ul>-->
		
		<form method='get' action='users.php?p=1'>
		 <input type="hidden" name="p" value="1">
		<div class="col-md-2">
		<div class="form-group">
		<input type="text" class="form-control" placeholder="Search by Keyword" name="keyword">
		</div>
		</div>
		<div class="col-md-2">
		<div class="form-group">
		<select class="form-control" name="user_status">
    <option value=''>--Search By Active Status--</option>
    <option value="Active" <?php if($_GET['user_status']=='Active') echo 'selected'; ?>>Active</option>
    <option value="inactive" <?php if($_GET['user_status']=='inactive') echo 'selected'; ?>>Inactive</option>
    <option value="Expired" <?php if($_GET['user_status']=='Expired') echo 'selected'; ?>>Expired</option>
</select>
		</div>
		</div>
		<div class="col-md-2">
		<div class="form-group">
		<select class="form-control" name="user_right">
    <option value=''>--Search By Right--</option>
    <option value="admin_right" <?php if($_GET['user_level']=='admin_right') echo 'selected'; ?>>Admin Right</option>
    <option value="user" <?php if($_GET['user_level']=='user') echo 'selected'; ?>>User</option>
</select>
		</div>
		</div>
		
		<div class="col-md-3">
		<div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                    </div>
		</form>
		
    </section>
    <!-- new section starts here-->
    <section class="user-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#list">Manage User</a></li>
                        <li><a data-toggle="tab" href="#adduser">Add User</a></li>
                        <!--                       <li>
                        <form class="form-inline" method='post' action='users.php?p=1' style="float:right; padding-right:30px;">
                         <div class="form-group">
                           <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                           <input type="hidden" name="p" value="1">
                       </div>
                       <div class="form-group">
                           <button class="btn blue" type="submit" name="c_search">Search</button>
                       </div>
                                           </form>
                   </li>-->
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="user-info">
        <div class="container-fluid">
            <div class="row">
                <div class="tab-content">
                    <!-- list starts here-->
                    <div id="list" class="tab-pane fade in active">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <!--BEGIN SAMPLE TABLE PORTLET-->
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption pull-left">
                                        <i class="fa fa-cogs"></i>Manage User
                                    </div>
                                    <div class="tools pull-right">
                                        <a title="" data-original-title="" href="javascript:;" class="reload">
                                            <i class="fa fa-refresh"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body" style="display: block;">
                                    <div class="table-scrollable">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Employee/Username</th>
                                                    <th>Display Username</th>
                                                    <th>Rights</th>
                                                    <th>Expiry Date</th>
                                                    <th>Reporting Managers</th>
                                                    <th>User ID</th>
                                                    <!--<th>Password</th>-->
                                                    <th>Contact No</th>
                                                    <!--<th>Email</th>-->
                                                    <th>Department</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                    <!--<th>Delete</th>-->
                                                </tr>
                                            </thead>
                                            <tbody class="bg-same">
                                                <?php
               if(isset($_GET['c_search']))
{
    $agg = "WHERE company='".$_SESSION['company']."'";

    if($_GET['keyword'] != '')
    {
        $agg .= " AND (
                    display_username LIKE '%".$_GET['keyword']."%'
                    OR name LIKE '%".$_GET['keyword']."%'
                    OR department LIKE '%".$_GET['keyword']."%'
                    OR user_status LIKE '%".$_GET['keyword']."%'
                    OR userid LIKE '%".$_GET['keyword']."%'
                    OR mobile LIKE '%".$_GET['keyword']."%'
                 )";
    }

    if($_GET['user_status'] != '')
    {
        $agg .= " AND user_status='".$_GET['user_status']."'";
    }
	
	if($_GET['user_right'] != '')
    {
        $agg .= " AND level='".$_GET['user_right']."'";
    }
}
else
{
    $agg = "WHERE company='".$_SESSION['company']."'";
}
                                                    $qrytrans = "select * from user $agg and (level='user' or level='admin_right')";
                                                            
                                                    //        $qrytrans="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."'";
                                                    $result1=  mysql_query($qrytrans);   
                                                    $total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows
                                                         
                                                    $a = mysql_num_rows($result1);
                                                    $max= ceil($a/15);
                                                    if (isset($_GET['p']))
                                                       { 
                                                        if ($_GET['p']<1)
                                                            { $p=1; }
                                                            else{
                                                        $p= $_REQUEST['p']; }}
                                                    else
                                                       { $p=1; }

                                                    if ($p>=$max)
                                                       { if ($p==1)
                                                            { $q=$r=1; }
                                                            
                                                         else
                                                            { $q= $p-1;
                                                              $r= $p;
                                                            }
                                                       }
                                                    elseif ($p=="1") 
                                                           { $q= $p;
                                                             $r= $p;
                                                           } 
                                                    else 
                                                       { $q= $p-1;
                                                         $r= $p;
                                                       }

                                                    $s=($p-1)*15;
                                                    $t=($r*15);
                                                     $qrytrans = "select * from user $agg and (level='user' or level='admin_right') order by name ASC limit $s,15";  
                                                    //                                  $qrytrans="select * from user where (level='user' or level='admin_right') and company='".$_SESSION['company']."' order by sno limit $s,15";
                                                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                                         
                                                    $i=1; /// intializing for row generation
                                                    $o=0;
                                                          while ($rowtrans = mysql_fetch_array($rstrans))
                                                    {
                                                        if($rowtrans['level']=='user')    //---if right is user => showing "User"
                                                        {
                                                            $rights='User';
                                                        }
                                                        elseif ($rowtrans['level']=='admin_right')  //---if right is admin_right => showing "Admin"
                                                        {
                                                            $rights='Admin';
                                                        }
                                                        
                                                        $j=(($_REQUEST['p']-1)*15)+$i;
                                                        echo '<tr id="row'.$j.'">';   //---Row Started for 1. // S No. // username // right** //  reporting manger** // userid // password** // contact** // email** // depart // status // delete 
                                                        echo '<td>'.$j.'<span id="usersno'.$j.'" style="height:0;width:0;display:none;">'.$rowtrans['sno'].' </span></td>';      //--- serial Number with user sno
                                                        echo '<td>'.$rowtrans['name'].'</td>';       //--- username
                                                        echo '<td>'.$rowtrans['display_username'].'</td>';       //--- username
                                                        echo '<td >'.$rights.'</td>';        //--- rights
                                                        echo '<td >'.$rowtrans['acc_exp'].'</td>';       //--- rights
                                                        echo '<td >'.$rowtrans['manager'].'</td>';       //--- reporting managers
                                                        echo '<td id="userid'.$j.'">'.$rowtrans['userid'].'</td>';       //--- userid
                                                        //echo '<td ><input class="wd150" type="text" readonly="readonly" id="password'.$j.'" value ="'.$rowtrans['password'].'"></td>';  //--- password
                                                        echo '<td >'.$rowtrans['mobile'].'</td>';  //--- mobile no
                                                        //echo '<td ><input class="wd150" type="text" readonly="readonly" id="email'.$j.'" value ="'.$rowtrans['email'].'"></td>';  //--- email
                                                        echo '<td id="department'.$j.'">'.$rowtrans['department'].'</td>';  //--- department
                                                        echo '<td id="user_status'.$j.'">'.$rowtrans['user_status'].'</td>';  //--- department
														?>
														
														<td>
    <a class="btn btn-default btn-xs" title="Edit"
       href="edit_user.php?id=<?php echo $rowtrans['sno']; ?>&return=<?php echo urlencode($_SERVER['QUERY_STRING']); ?>">
        <i class="fa fa-pencil"></i>
    </a>

    <a class="btn btn-default btn-xs" title="User Permissions"
       href="userss_permissions.php?id=<?php echo $rowtrans['sno']; ?>&p=<?php echo $p; ?>&return=<?php echo urlencode($_SERVER['QUERY_STRING']); ?>">
        <i class="fa fa-user-secret"></i>
    </a>
</td>
                                                       <?php
                                                        //echo '<td ><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></button></td>'; //--- edit button
                                                        /*
                                                        echo '<td><button id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i></button>
                                                                  <button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-primary btn-sm"><i class="fa fa-close"></i></button>
                                                              </td>';
                                                              */
                                                        echo '</tr>';
                                                        $i++;
                                                    }
                                                  ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5 col-sm-6">
                                            <div aria-live="polite" role="status" id="sample_1_info"
                                                class="dataTables_info">
                                                <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-7 col-sm-6">
                                            <div id="sample_1_paginate"
                                                class="dataTables_paginate paging_bootstrap_full_number">
                                                <ul style="visibility: visible;" class="pagination">
                                                    <?php
                                                    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                                                    $pag='p='.$_REQUEST['p'];
                                                    $lop=$_REQUEST['p']-1;
                                                    $pop=$_REQUEST['p']+1;
                                                    $amla='p='.$lop;
                                                    $amlp='p='.$pop;
                                                    $frt ='p=1';
                                                    $lst='p='.$max;

                                                    echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                                    if ($_REQUEST['p']>1)
                                                    { 

                                                    echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                                                    }
                                                    for($i=1; $i<=$max; $i++)
                                                    { 
                                                         if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                                          {
                                                        $pag='p='.$_REQUEST['p'];
                                                          $aml='p='.$i;
                                                          if($i==$_REQUEST['p'])
                                                          {
                                                          $active='active';
                                                          }
                                                          else{$active='';}
                                                         echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                                          echo $i;
                                                          
                                                          echo "</a></li>";
                                                        }
                                                        }

                                                    if ($_REQUEST['p']<$max)
                                                    { 
                                                        echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                                                    }

                                                     echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--END SAMPLE TABLE PORTLET-->

                            <!-- Important Note about page -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box box-default no-border-radius">
                                        <div style="cursor: move;" class="box-header ui-sortable-handle">
                                            <h3 class="box-title">User Guidelines:</h3>
                                        </div>
                                        <div class="box-body">
                                            1. This tab shows the list of registered users ( Team Members account) after
                                            addition from the next tab “Add User”.

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Important Note about page -->

                        </div>
                    </div>
                    <!--/ list ends here-->
                    <!--add user starts here-->
                    <div id="adduser" class="tab-pane fade">
                        <!--add user contact form starts here-->

                        <!--  **************************************** ADD USER FORM***************************************************************** -->

                        <div class="col-md-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-user"></i> Add New User/add
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                    <?php
                    
                                $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";     
                                $rs_department=  mysql_query($qry_department,$db);
                                $department="";
                                while ($row_department = mysql_fetch_array($rs_department)) {
                                    $department .= "<option value='".$row_department['name']."'>".$row_department['name']."</option>";
                                }
                                
                                ?>
                                    <?php                 
                                    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);           
                                    $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
                                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                                    $rowre = mysql_fetch_assoc($rstransv);
                                    //echo $rowre['user_no'];
                                            

                                    $qrymngr="select * from user where (manager='".$rowre['name']."' or userid='".$_SESSION['user_id']."') and company='".$_SESSION['company']."' order by name";
                                    $rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
                                    $mngr='';
                                    while($rowmngr = mysql_fetch_assoc($rsmngr))
                                    {
                                        $mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
                                    }
                 
                                    $qrytransv1="select * from user where (level='distributor' or level='user' or level='admin_right') and user_status!='Disabled' and company='".$_SESSION['company']."'";
                                    $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
                                    $rowre1 = mysql_num_rows($rstransv1);
                                    //echo $rowre1;
                                  
                                  
                                    $qry_no="select user_no from user where level='admin' and company='".$_SESSION['company']."'";
                                    $rs_no = mysql_query($qry_no, $db) or die (mysql_error($db));
                                    $row_no = mysql_fetch_assoc($rs_no);
                                  
                                    if($row_no['user_no']<=$rowre1)
                                    {
                                          echo '<h1 class="alert alert-info" role="alert">Sorry!! Plz buy license for this service.<h1>';         
                                    }
                                    else
                                    {
                                    ?>

                                    <form class="horizontal-form" action="users.php?p=1" id="addUser" method="post">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">User/Employee Name <span style="font-size:12px;color:red">(This field becomes non-editable after saving)</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-user"></i>
                                                            </span>
                                                            <input class="form-control" name="username" id="username"
                                                                placeholder="Enter your employee name" type="text"
                                                                required="">
                                                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_username"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Employee Type</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="p_type"
                                                                id="p_type" required="">
                                                                <option value="">Select Employee Type</option>
                                                                <option value="Permanent">Permanent</option>
                                                                <option value="Contract">Contract</option>
                                                                <option value="Trainee">Trainee</option>
                                                                <option value="DailyWages">Daily Wages</option>
                                                            </select>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-10">
                                                            <div class="form-group">
                                                                <label class="control-label">Department </label>
                                                                <div class="input-group">
                                                                    <span class="input-group-addon">
                                                                        <i class="fa fa-edit"></i>
                                                                    </span>
                                                                    <select class="form-control" name="department"
                                                                        id="department">
                                                                        <!--<option value="">Select Department</option>-->
                                                                        <?php echo department_list($db,$_SESSION['company_id']); ?>
                                                                    </select>
                                                                    <!--<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_department"></span>-Alredy exists  ! -->
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="control-label">&nbsp;</label>
                                                            <a href="department_setting.php">
                                                                <span class="input-group-addon form-control ">
                                                                    <i class="fa fa-plus"></i>
                                                                </span>
                                                            </a>
                                                            <!--                                            <div class="input-group " data-toggle="modal" data-target="#myModal">
                                                              <span class="input-group-addon form-control ">
                                                                <i class="fa fa-plus" ></i>
                                                              </span>
                                                        </div>-->
                                                        </div>
                                                    </div>
                                                </div>
												
												
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Contact No</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-phone"></i>
                                                            </span>
                                                            <input class="form-control" id="contact" name="contact"
                                                                placeholder="Enter your contact no" type="tel"
                                                                required="">
                                                                <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_contact"></span>
                                                            <!---Alredy exists  ! -->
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
                                      <input type="text" name="ivr_mobile" id="ivr_mobile" class="form-control"  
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
												
												
                                                <!--                              </div>
                                                <div class="row">-->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label">Employee Code (User ID)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-user"></i>
                                                            </span>
                                                            <input class="form-control" name="userid" id="userid"
                                                                onkeyup="check_user();" oninput="this.value = this.value.replace(/\s/g, '');" placeholder="Enter your user id"
                                                                type="text" required="">
                                                            <span style="font-weight: bold;
                                                                color: red;
                                                                position: absolute;
                                                                color: white;
                                                                border-radius: 13px;
                                                                position: absolute;
                                                                padding: 4px;
                                                                font-size: 11px;
                                                                background-color: grey;
                                                                z-index: 17;
                                                                right: -1px;
                                                                top: 35px;" id="username_msg"></span>
                                                            <!---Alredy exists  ! -->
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
                                                            <input type="text" name="emp_post" class="form-control"
                                                                value="" placeholder="Post" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Email Address</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-envelope-o"></i>
                                                            </span>
                                                            <input class="form-control" name="useremail" id="useremail"
                                                                placeholder="Enter your email address" type="email"
                                                                required="">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_email"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--                              </div>
                                                            <div class="row">-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Level</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="manager_level"
                                                                id="manager_level" required=""
                                                                onchange="selectManager(this.value);">
                                                                <option value="">Select Reporting level</option>
                                                                <option value="4">Level-4</option>
                                                                <option value="3">Level-3</option>
                                                                <option value="2">Level-2</option>
                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_level"></span>
                                                            <!---Alredy exists  ! -->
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
                                                            <select class="form-control" name="manager" id="manager">
                                                                <option value="">Select Reporting Manager</option>

                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_manager"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--                              </div>
                                                        <div class="row">-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Password</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-key"></i>
                                                            </span>
                                                            <input class="form-control"
                                                                placeholder="Enter your password" autocomplete="off"
                                                                name="newpsw" id="newpsw" oninput="this.value = this.value.replace(/\s/g, '');" type="password" required="">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_newpsw"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label"> License Key</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control" name="lic_key" id="lic_key"
                                                                data-id="expired_date" required=""
                                                                onchange="get_lic_key(this.value);">
                                                                <?php echo licenses_list($db,$_SESSION['company']);?>
                                                            </select>
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_lic_key"></span>
                                                        </div>
                                                        <!--                                    <div class="input-group">
                                                          <span class="input-group-addon">
                                                            <i class="fa fa-key"></i>
                                                          </span>
                                                            <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" placeholder="Enter your License Key" type="text">
                                                            <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_lic_key"></span>-Alredy exists  ! 
                                                        </div>-->
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Expired Date</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-calendar"></i>
                                                            </span>
                                                            <input class="form-control" name="expired_date"
                                                                id="expired_date" readonly="" required=""
                                                                placeholder="Enter your Expired Date" type="text">
                                                            <span
                                                                style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;"
                                                                id="span_expired_date"></span>
                                                            <!---Alredy exists  ! -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-actions" style="text-align:right;">
                                            <input type="submit" name="newuser" value="Submit" class="btn blue">
                                            <!--<button class="btn blue" type="submit" name="newuser">Add User</button>-->
                                            <!--<button class="btn blue" type="button" onclick="formValidJson();">Add User</button>-->
                                            <button class="btn default" type="button">Reset</button>
                                        </div>
                                    </form>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Important Note about page -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box box-default no-border-radius">
                                        <div style="cursor: move;" class="box-header ui-sortable-handle">
                                            <h3 class="box-title">User Guidelines:</h3>
                                        </div>
                                        <div class="box-body">
                                            1. “Add User” Tab facilitates you to add user accounts for all team members
                                            followed by License credit is available.
                                            <br>2. Enterprise has to buy license credit to create number of users.
                                            <br>3. Make sure while providing Employee Name &amp; User ID as it would not
                                            be editable once submitted.
                                            <br>4. Must have plan to deploy user registration as user account can’t be
                                            deleted once addition done.
                                            <br>5. User License can be taken any-time &amp; would be valid for 1 Year by
                                            paying appropriate user license fee.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Important Note about page -->

                        </div>
                        <!--add user contact form starts here-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--ends section here---->
</div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                        class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel">Add New Department</h4>
            </div>
            <div class="modal-body">
                <!-- form code starts -->

                <div class="panel-body">
                    <form role="form" method="post" action="users.php?p=1">

                        <div class="row">
                            <div class="form-group col-xs-10 col-md-offset-1">
                                <label>Department Name</label>
                                <input type="text" name="new_department" class="form-control input-sm">
                            </div>


                            <div class="row">
                                <div class="form-group col-xs-3 col-md-offset-3">
                                    <input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
                                </div>

                                <div class="form-group col-xs-3">
                                    <input type="submit" name="submit_department" value="Submit"
                                        class="btn btn-primary btn-block">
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
</div>
<!----------------------- End : Your page Content ----------------------->
<script src="js/usersScript.js"></script>
<!------------Customers Page Script ------------>
<?php include_once("footer.php");
    }
 ?>
<script type="text/javascript">
function check_user() {
    var check_priority = $('#userid').val();
    var dt = "username=" + check_priority;
    $.ajax({
        url: 'check_username.php',
        type: 'GET',
        cache: false,
        contentType: false,
        crossDomain: true,
        processData: false,
        data: dt,
        success: function(result) {
            if (result.priority == 'FALSE') {
                $('#username_msg').html(result.priority_msg);
                $('#userid').val('');
            } else {
                $('#username_msg').html(result.priority_msg);
            }
        },
        error: function(e) {
            alert(JSON.stringify(e));
        }
    });
}
//    -------------------------get HSN
function get_lic_key(obj) {
    //   var pat = $(obj).val();
    var pat = document.getElementById("lic_key").value;
    //   var pat2 = '#'+$(obj).data('id');
    var pat2 = 'expired_date'; //.data('id');
    //    alert(pat2+''+pat);
    $.post('get_lic_key.php', {
        id: pat
    }, function(result) {
        if (result.sts == 'FALSE') {
            $('#span_lic_key').show();
            $('#span_lic_key').text(result.val);
            //           $(pat2).val('');  
            $('#expired_date').val('');
        } else {
            //            $(pat2).val(result.sts); 
            $('#expired_date').val(result.sts);
            $('#span_lic_key').hide();
        }

        //            alert('ee'+result); 
    });
}
</script>
<script type="text/javascript">
$(document).ready(function() {
});
</script>