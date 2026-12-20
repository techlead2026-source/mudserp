<?php

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);  
include_once('chklogin.php');
     if ($val==1)
     {
		 if (!has_permissions('SD_13')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Edit Ticket Details Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		 
		 function ticket_form_permission($lead_permissionss, $type = 'field'){
    $db = $GLOBALS['db'];
    $querys = "SELECT * FROM custom_ticket_form WHERE userid = '" . $_SESSION['user_id'] . "' and company_id='" . $_SESSION['company_id'] . "'";
    $rs_selects = mysqli_query($db,$querys) or die(mysqli_error($db));

    $rows = mysqli_fetch_assoc($rs_selects);

    if(!empty($rows)){
        $f_per = explode(',',$rows['field_per']);  // for field visibility
        $e_per = explode(',',$rows['edit_per']);   // for field editability
    } else {
        $query = "SELECT * FROM custom_ticket_form WHERE userid = '0'";
        $rs_select = mysqli_query($db,$query) or die(mysqli_error($db));
        $row = mysqli_fetch_assoc($rs_select);
       if (!empty($row)) {
            $f_per = explode(',', $row['field_per']);
            $e_per = explode(',', $row['edit_per']);
        } else {
            // If no default is found, assume all fields are visible/editable
            $f_per = [];
            $e_per = [];
        }
    }

    if ($type == 'field') {
        return empty($f_per) || in_array($lead_permissionss, $f_per) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right');
    }
    elseif ($type == 'edit') {
        return empty($e_per) || in_array($lead_permissionss, $e_per) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right');
    }

    return false;
}



      // visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
       $menu_active="list_ticket";
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar1.php");   /*----------*/
    //==============================================================// 
    // IVR Accounts
    $acc_activate="0";
    $deskphone="";
    $authcode = "";
    $ivr_acc_type = "";
    $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($db,$qry_exist);
    while($info = mysqli_fetch_assoc( $dataExist )){
      $acc_activate = $info['acc_activate'];
      $deskphone = $info['deskphone'];
      $authcode = $info['authcode'];
      $ivr_acc_type = $info['acc_type'];
    }
         
	?>
  <?php

  $id = $_GET['id'];

  $sql_ticket = "select * from support_tktdetails where tkt_id = '$id' ";

  $data = mysqli_query($db, $sql_ticket);
  $row = mysqli_fetch_array($data);
  

  $tkt_id = $row['tkt_id'];
  $subject = $row['subject'];
  $department = $row['department'];
 $date_opened = formatDateByCompany($row['date']);
		$hasTime = (date('H:i:s', strtotime($row['date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $date_opened)) {
    $date_opened .= ' ' . date('H:i:s', strtotime($row['date']));
}
  $level = $row['level'];
  $esc_lvl = $row['esc_lvl'];
  $status = $row['status'];
  $service = $row['service'];
  $category = $row['category'];
  $status = $row['status'];
  $assign_to_caller = $row['assign_to'];

  $qry_name = "select name, userid, contact from customer where (email='".$row['cust_id']."' OR authority_email = '".$row['cust_id']."') AND company_id = '".$_SESSION['company_id']."' ";
  $rs_name = mysqli_query($db, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  $contact_phone = $row_name['contact'];
  // Data Masking for contact phone
if(logged_userdata('sales_masking') == 0 && logged_userdata('level') != 'admin'){
    $contact_phone = substr($contact_phone, 0, -4) . 'XXXX';
}

//  $service  = $row_name['service '];



// === Assignee No ====
$caller_no="";
$qrytrans_11 = "select mobile from user where userid='".$assign_to_caller."' AND company_id = '".$_SESSION['company_id']."' limit 1";
$rstrans_11 = mysqli_query($db,$qrytrans_11) or die(mysqli_error($db));
while ($user_data1 = mysqli_fetch_array($rstrans_11)) {
    $caller_no = $user_data1['mobile'];
}
// === Assignee No. #END ===

  ?>


<!----------------------- Start : Your page Content ----------------------->
<style>

@media screen and (max-width:1024px){
.ticket-boxxx{
	padding:  0px;
}
.ticket-boxxx-container{
	display:grid;
}
#ticket-box-order1{
	order:1;
}
#ticket-box-order2{
	order:2;
}

@media screen and (max-width:768px){
	.nav-tabs.nav-justified{
		display:inline-flex;
	}
	.nav-tabs.nav-justified li{
		margin-right:35px;
	}
}
</style>
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header">
		
          <div class="col-md-12 text-right ptb-5">
		  
		  
            
            <?php 
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $domainName = $_SERVER['HTTP_HOST'].'/';
            $SITE_URL = $protocol.$domainName;
            $url = $SITE_URL.'task/checklist-task1.php?s_id='.$tkt_id;
			if($_SESSION['level'] =='user'){
            $url_all = $SITE_URL . 'task/group-task.php?p=1&s_id=' . $tkt_id . '&search';
			}
			else{
				 $url_all = $SITE_URL . 'task/all_task.php?p=1&s_id=' . $tkt_id . '&search';
			}
			
            $url_checklist = $SITE_URL.'task/checklist-task.php?u_s_id='.$tkt_id; 
            ?>
            <a href="javascript:void(0);" onclick="openInNewTabb('<?php echo $url ?>')" title="Click To Backend Team Collabration" id="btn btn-default btn-xs" class="btn btn-default btn-xs" title="Add Task"> <i class="fa fa-plus" aria-hidden="true"></i> Backend Team Collabration</a>

            <!--<a  href="<?php echo $url_checklist; ?>" title='Click To add check list Task' id='btn btn-default btn-xs' class='btn btn-default btn-xs' title='check list Task'> <i class='fa fa-plus' aria-hidden='false'></i></a>-->

            <a href="javascript:void(0);" onclick="openInNewTabb('<?php echo $url_all ?>')" title='Click To View Task' id='btn btn-default btn-xs' class='btn btn-default btn-xs' title='View Task'> <i class='fa fa-tasks' aria-hidden='true'></i></a>
          </div>
          <div class="pull-right">
            
          </div>
        </section>
<form method="post" action="edit_ticket.php">
    <input type="hidden" name="id" value="<?php echo $row['id'] ?? ''; ?>" />

        <section class="cus-list ">
          <div class="container-fluid">
            <div class="row ticket-boxxx-container">
              <div class="col-md-3 ticket-boxxx" id="ticket-box-order2">
              <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Ticket ID: <?php echo $tkt_id; ?></h4>
                    </div>
                  </div>
                <div class="box-body">
                  
                  <h5>by <strong>Company Name:</strong> <?php echo $customer_name; ?></h5>
                  <h6><strong>Contact Person:</strong> <?php echo $contact_person; ?></strong></h6>
                  <h6><strong>Contact Phone:</strong> 

                  <?php
                  if($acc_activate == '1'){
                    if($ivr_acc_type == '2'){ 
                      // TATA IVR-->
                      if(!empty($caller_no)){ ?>
                        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_support_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?=$contact_phone;?>&api=<?=$authcode;?>&id=<?=$_GET['id']?>&urls=service" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
                      <?php } else {
                        echo '<a class="text-primary" data-toggle="tooltip" data-placement="top" title="Ticket not Assigned Yet" href="#"><i class="fa fa-volume-control-phone"></i>'.$contact_phone.'</a>';
                      }
                    } else if($ivr_acc_type == '1'){
                      // Caller Desk
                      if(!empty($caller_no)){ ?>
                        <a onclick="click_to_call('<?=$caller_no;?>', '<?=$contact_phone?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
                      <?php } else {
                        echo '<a class="text-primary" data-toggle="tooltip" data-placement="top" title="Ticket not Assigned Yet" href="#"><i class="fa fa-volume-control-phone"></i>'.$contact_phone.'</a>';
                      }
                    } else {
                      // Nothing...
                      echo $contact_phone;
                    }
                  } else {
                    // Deactive Account
                    echo $contact_phone;
                  }
                  ?>
                  
                  <!--<?php if($acc_activate == '1'){ ?>
                    <?php if(!empty($caller_no)){ ?>
                      <a onclick="click_to_call('<?=$caller_no;?>', '<?=$contact_phone?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
                    <?php } else { ?>
                      <a class="text-primary" data-toggle="tooltip" data-placement="top" title="Ticket not Assigned Yet" href="#"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
                    <?php } ?>
                  <?php } else { ?>
                      <?=$contact_phone;?>
                  <?php } ?>
                  </strong>-->
                  </h6>
                  <h6><strong>Service Name:</strong> <?php echo $service; ?></strong></h6>
                  <ul class="list-group">
                    <li class="list-group-item">
                    <span class="badge badge-success"><?php echo $date_opened; ?></span>
                    Generated On
                    </li>
                    <li class="list-group-item">
                    <span class="badge label-info"><?php echo get_display_username_by_id($row['add_by']); ?></span>
                    Add On
                    </li>
                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo display_priority_name($level); ?></span>
                    Ticket Priority 
                    </li>
                    <li class="list-group-item">
                      <span class="label label-sm label-danger pull-right"><?php echo $status; ?></span>
                    Ticket Status
                    </li>
                  </ul>
                </div>
              </div>
          </form>

          <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Update Ticket Status</h4>
                    </div>
                  </div>
                <div class="box-body">

               
         <form method="POST" action="support_ticket_update.php" accept-charset="UTF-8" role="form1" class="ticket-status-form form-horizontal" name="status" id="status">
		 <input type = "hidden" name="old_status_name" value="<?php echo $row['status'];?>">
                 <input type="hidden" name="id" value="<?php echo $row['tkt_id']; ?>">
                      <div class="form-group">
                        <label for="ticket_status" class="control-label col-sm-3">Status</label>
                        <div class="col-sm-9">
						
		<?php
$permanent_statuses = [
    "New Open",
    "In Progress",
    "Closed"
];

$company_id = $_SESSION['company_id'];
$custom_list = [];

$q = mysqli_query($db, "
    SELECT status_data
    FROM custom_ticket_status
    WHERE company_id = '$company_id'
    LIMIT 1
");

if ($q && mysqli_num_rows($q) > 0) {
    $status_row = mysqli_fetch_assoc($q);
    $custom_list = json_decode($status_row['status_data'], true);

    if (!is_array($custom_list)) {
        $custom_list = [];
    }
}

// Permanent + custom statuses; duplicates remove karna
$all_statuses = array_values(array_unique(array_merge(
    $permanent_statuses,
    $custom_list
)));

$current_status = $row['status'] ?? '';
?>

<select
    title="Status"
    tabindex="-1"
    class="form-control js-example-diacritics"
    onchange="this.form.submit()"
    id="ticket_status"
    name="ticket_status"
>
    <?php foreach ($all_statuses as $status) { ?>
        <option
            value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"
            <?php echo ($current_status === $status) ? 'selected' : ''; ?>
        >
            <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
        </option>
    <?php } ?>
</select>
					  
					  
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
					  
					  
                      
                    </form>
					<?php
					if (isset($_SESSION['otp']) && $row['status']!='Closed' && $_SESSION['ticket_id']==$row['tkt_id']) {
    $otp = $_SESSION['otp']; 
    ?>
    <form action="support_ticket_update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['tkt_id']; ?>">
        <input type="hidden" name="ticket_status" value="Closed">
		 <input type="hidden" name="session_otp" value="<?php echo $otp; ?>">
        <input type="number" name="entered_otp" placeholder="Enter OTP" required>
        <button type="submit">Submit</button>
    </form>   
    <?php
} 
?>     
                  </div>
                </div>

                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Update Ticket Priority</h4>
                    </div>
                  </div>
                <div class="box-body">
  
    
      <form method="POST" action="support_ticket_update.php" accept-charset="UTF-8" role="form2" class="ticket-status-form form-horizontal" name="priority" id="priority">
          <input type="hidden" name="id" value="<?php echo $row['tkt_id'];?>">
                      <div class="form-group">
                        <label for="ticket_status" class="control-label col-sm-3">Priority</label>
                        <div class="col-sm-9">
                      <select title="Status" tabindex="-1" class="form-control js-example-diacritics" placeholder="Select Status" onchange="this.form.submit()" id="ticket_status" name="ticket_priority">

                    <!-- <option><?php echo $row['level']; ?><br /></option>
                        <option value="Critical">Critical</option>
                          <option value="High">High</option>
                          <option value="Medium">Medium</option>
                          <option value="Low">Low</option>
                          <option value="Very Low">Very Low</option>-->
						  
						  <?php echo display_priority($_SESSION['company_id'],$row['level'])?>
                      </select>
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
                      
        </form>
                  </div>
                </div>
              </div>


              <div class="col-md-9 ticket-boxxx" id="ticket-box-order1">
                <!--<div class="box-info full">-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title"> Ticket Details</h4>
                    </div>
					
			<?php 
            
            $url1 = 'view_ticket_history.php?id='.$id; 
            
            ?>
           
					
                   
			<!--	<a href='<?php echo $page_link; ?>view_ticket_history.php?id=<?php echo $id ?>' 
					onclick='window.open("<?php echo $page_link; ?>view_ticket_history.php?id=<?php echo $id ?>", "newwindow", "width=950,height=2000"); return false;'>
                     <i class="fa fa-eye"></i>Open Ticket History</a>-->
					 
					 <div class="caption pull-right">
					<a href="javascript:void(0);" onclick="openInNewTabb('<?php echo $url1 ?>')" title="Click To View Ticket History" id="" class="" title=""><i class="fa fa-eye"></i> Open Ticket History</a>
                    </div>
					
                  </div>
                <div class="box-body">
                  <ul class="nav nav-tabs nav-justified" >
                    <li class="active"><a href="#detail" data-toggle="tab"><i class="fa fa-arrows"></i> Detail</a></li>
                    <li class=""><a href="#assign" data-toggle="tab"><i class="fa fa-plus"></i> Assign</a></li>
                    <li><a href="#attachment" data-toggle="tab"><i class="fa fa-paperclip"></i> Attachment</a></li>
                  </ul>
                  <div class="tab-content">
<!--start code tab1-->
<?php

if(isset($_POST['submit']))
{

    
$target_dir = $_SERVER['DOCUMENT_ROOT']."/support/uploads/";
        
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);


// Check file size
if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
}
elseif ($_FILES["fileToUpload"]["size"] > 1000000) {
    //echo "Sorry, your file is too large.";
    echo "<script>alert('Sorry, your file is larger than 1 MB.'); history.back();</script>";
    $uploadOk = 0;
}
// Allow certain file formats
if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
}
// elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
// && $imageFileType != "gif" && $imageFileType != "zip" && $imageFileType != "rar" ) {
    // echo "<script>alert('Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.'); history.back();</script>";
    // $uploadOk = 0;
// }
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    //echo "Sorry, your file was not uploaded.";
    echo "<script>alert('Sorry, your file was not uploaded.'); history.back();</script>";
// if everything is ok, try to upload file
} else {
    
    $qry_tkt="select * from support_tktdetails where tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_tkt=mysqli_query($db, $qry_tkt) or die(mysqli_error($conn));
    $row_tkt=mysqli_fetch_array($rs_tkt);

    $tkt_id = $row_tkt['tkt_id'];
    
    $qry_name="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
    $rs_name=mysqli_query($db, $qry_name) or die(mysqli_error($conn));
    $row_name=mysqli_fetch_array($rs_name);
    
    $qry_updt_tkt="update support_tktdetails set status='In Progress', level='".$_POST['level']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($db, $qry_updt_tkt);
    
    if($row_tkt['assign_to']=='Not Assigned')
    {
    $qry_updt_tkt="update support_tktdetails set assign_to='".$_SESSION['user_id']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($db, $qry_updt_tkt);
    }
    
    $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,status,level,remark,remark_adder,company_id,ticket_add_by,response_given) values('".$_POST['id']."','".$row_tkt['cust_id']."','".$row_tkt['department']."','In Progress','".$_POST['level']."','".mysqli_real_escape_string($db,$_POST['remark'])."','".$row_name['name']."','".$_SESSION['company_id']."','".$_SESSION['user_sno']."','Yes')";
    $exe_qry_tkt=mysqli_query($db, $qry_tkt_trans);
if($exe_qry_tkt){
    visited($_SERVER['REMOTE_ADDR'], 'Updated:MIS Report Management/Help Desk Report/Updated Ticket Reply | Ticket ID: '.$_POST['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
}
    
    
    $qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$row_tkt['cust_id']."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
    
     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
		visited($_SERVER['REMOTE_ADDR'], 'Uploaded:MIS Report Management/Help Desk Report/Uploaded Attachment | Ticket ID: '.$_POST['id'].' | File: '.$file_name, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        
        $qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
$exe_update=$conn->query($qry_update);





echo '<script>
const form = `<input name="file" id="uploadfile" type="file" accept="image/*">`;
 
   
    const file = form.files[0];
     console.log(file);
    const fr = new FileReader();
    fr.readAsArrayBuffer(file);
    fr.onload = (f) => {
      const url = "https://script.google.com/a/macros/borgerp.com/s/AKfycbwfn0xAjrootie99faF1g2z0uRUydY5DSMLKEp-A_AUuYerL79HklwZmaXqGu5bcOv8/exec"; // Please set the URL of Web Apps.

      const qs = new URLSearchParams({
        filename: file.name,
        mimeType: file.type,
      });
      fetch(`${url}?${qs}`, {
        method: "POST",
        body: JSON.stringify([...new Int8Array(f.target.result)]),
      })
        .then((res) => res.json())
        .then(console.log)
        .catch(console.log);
    };
</script>';

// print_r($_FILES);

// echo "string";



             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }
    
    
     /*
     * Email code
     */
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rs_info = mysqli_query($db, $qry_info) or die (mysqli_error($conn));
$row_info = mysqli_fetch_assoc($rs_info);
    
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1)
{
	
		// Sender Email
		$qry_email="select email, leadofy_active, leadofy_api_key from user where level='admin' and company_id='".$_SESSION['company_id']."'";
		$rs_email=$conn->query($qry_email);
		$row_email=$rs_email->fetch_assoc();
		$sender_email=$row_email['email'];
    $leadofy_active=$row_email['leadofy_active'];
		$leadofy_api_key=$row_email['leadofy_api_key'];
	
//    $qry_email="select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
//                $rs_email=$conn->query($qry_email);
//                $row_email=$rs_email->fetch_assoc();
//                $email=$row_email['email'];
//    
//    $qry_email1="select email from user where level='user' and userid='".$row_tkt['assign_to']."' and company_id='".$_SESSION['company_id']."'";
//                $rs_email1=$conn->query($qry_email1);
//                $email1='';
//                while($row_email1=$rs_email1->fetch_assoc())
//                {
//                $email1 .=','.$row_email1['email'];
//                }
    
//                $qry_name1="select name from customer where email='".$row_tkt['cust_id']."' and company_id='".$_SESSION['company_id']."'";
//    $rs_name1=mysqli_query($db, $qry_name1) or die(mysqli_error($conn));
//    $row_name1=mysqli_fetch_array($rs_name1);
                
//    $to=$row_tkt['cust_id'].$email1;
    $to=$row_tkt['cust_id'];
//echo $to;

$subject = "[Ticket Id-".$_POST['id']." #] ".$row_tkt['subject'];
//echo $subject;
$message = '';
$message .= '<span style=font-size:15px;>'.$_POST['remark'].'</span>';
$message .= 'Priority: ' .$_POST['level'].'<br>';
$message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br><br>';
$message .= 'Regards<br>';
$message .= 'SERVICE ADMIN <br>'.$row_name['name'];
$message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: '.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
//$from = $row_info['reply_to'];
$from = $sender_email;
//echo $from;
//echo $message;
   //$headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
   //$headers .= "CC: ".$email."\r\n";
   //echo $email;
    //$headers .= "Content-type: text/html\r\n";
    //mail($to,$subject,$message,$headers);
     $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 
    //send_mail($message3,$subject,$to,$from,$row_info['emailer_name']); 
    if($leadofy_active == 'Yes'){
      $leadofy_api_key = $leadofy_api_key;
    } else {
      $leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
    }
	$api_key = getEmailApiKey($db);
    leadofy_mail_api(
	$api_key,
	$subject, 
	$to, 
	'1', 
	$message3, 
	"#", 
	$row_info['emailer_name'], 
	$from, 
	$row_info['reply_to_name'],
	$row_info['reply_to_email']
	);
    //      $qry_exist = "select intract_key from whatsapp_key where  company_id = '".$_SESSION['company_id']."'";
    //  $rs_email=$conn->query($qry_exist);
    //  $row_email=$rs_email->fetch_assoc();
    //  $token = $row_email['intract_key'];
    // include_once '../intrecat_main_file.php';
    // if($token){
    //   // print_r($cust_name);
    //   intrecat_send_sms($cust_name,$cust_mobile,$message,$token,$db);
    // }








}
}
    print "<script>window.location='/admin/support/edit_ticket.php?id=".$tkt_id."'</script>";
}
}

$qry_tkt="select * from support_tktdetails where tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
$rs_tkt=mysqli_query($db, $qry_tkt) or die(mysqli_error($conn));
$row_tkt=mysqli_fetch_array($rs_tkt);

$tkt_id = $row_tkt['tkt_id'];

?>


                    <!--tab no 1-->
                    <div id="detail" class="tab-pane animated fadeInRight active">
<?php
        if($row_tkt['status']!='Closed')
        {
        ?>
            <form id="form" role="form3" method="post" action="edit_ticket.php" enctype="multipart/form-data" name="details">
          
            <input type="hidden" name="id" value="<?php echo $row_tkt['tkt_id'] ?>">
                      <div class="user-profile-content">
                        <h5><strong>Ticket</strong> Description </h5>
                        <!--<p><b>Ticket ID: <?php echo $row_tkt['tkt_id']; ?></b></p>-->
                        
                        <p><b>Subject: <?php echo $row_tkt['subject']; ?></b></p>
                        <!--<div class="summernote"></div
                   <input type="hidden" name="id" value="<?php echo $row_tkt['tkt_id'] ?>">-->

                   <div class="row">
				   <div class="col-md-6">
                        <div class="form-group">
                          <label>Select Templates</label>
                              <select name="template" class="form-control" onchange="selectTemplate(this.value)">
                                  <option value="">Select Template</option>
                                  <?php
								
                                  $qrytrans="select * from tbl_sev_template WHERE company_id = '".$_SESSION['company_id']."' order by id DESC";
                                  $rstrans = mysqli_query($db, $qrytrans) or die (mysqli_error($conn));
                                  while ($rowT = mysqli_fetch_array($rstrans))
                                  {
                                  ?>
                                  <option <?php if($_GET['temp'] == $rowT['id']){ echo "selected"; } ?> value="<?=$rowT['id'];?>"><?=$rowT['name'];?></option>
                                  <?php } ?>
                              </select>
                          </div>
                      </div> 
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Ticket Priority Level</label>
                              <select name="level" class="form-control js-example-diacritics" required>
                                 <?php echo display_priority($_SESSION['company_id'],$row_tkt['level'])?>
                              </select>
                          </div>
                      </div>
                      
                  </div>
              

                

                   <label>Message Reply</label>
                      <?php if( !empty($_GET['temp']) ){ 
                        $qrytransv="select content from tbl_sev_template where id='".$_GET['temp']."'";
                        $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
                        $rowtransv1 = mysqli_fetch_array($rstransv);
                      ?>
                        <textarea name="remark" id="remark" class="form-control summernote" placeholder="Enter Message" rows="7"><?=$rowtransv1['content'];?></textarea>
                      <?php } else { ?>
                        <textarea name="remark" id="remark" class="form-control  summernote" placeholder="Enter Message" rows="7"></textarea>
                      <?php } ?>
                        <div class="form-group relative">
                        <label> Attach File: <span style="font-size:11px">(Only JPG,JPEG,PNG,webp Image less than 1 MB)</span></label>

                         <input  type="file" accept="image/*" name="fileToUpload" id="fileToUpload1">
          <!--<br>
           <span id="addsaurav" >Upload Drive</span>

            <br><br>
           <input type="text" class="form-control" name="url_drive" id="url_drive">-->
		   <script>
		   document.getElementById('fileToUpload1').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const maxSize = 1 * 1024 * 1024;
    if (!allowedTypes.includes(file.type)) {
        alert('Invalid file type. Only jpg, jpeg, png, WEBP are allowed.');
        this.value = '';
        return;
    }
	
    if (file.size > maxSize) {
        alert('File is too large. Maximum allowed size is 1MB.');
        this.value = '';
        return;
    }
});
		   </script>
                        </div>

                       

                        <div class="form-group fl-wd" >
                                            <?php

                  $qrytransv="select * from add_ticket_information where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
      $rowre = mysqli_fetch_assoc($rstransv); 
      if($rowre){
//          print_r($rowre);




                                $qrycat =
                                    "select * from add_ticket_information where company_id='" .
                                    $_SESSION["company_id"] .
                                    "' order by col_order asc";
                                 $rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
                                $cat='';
                                $ipi=0;
								$edt=0;
                                while($row_cat = mysqli_fetch_assoc($rscat))
                                { $ipi++;
							$edt++;
							
							
								
                                $v_id =$row_cat['col_order'];



                                  $cus_val =$row_tkt['extra_col'.$v_id];
                                //       print_r($cus_val);


                                // die;
								if(ticket_form_permission('edt_'.$edt)){ 
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'disabled'; ?>  <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>"  >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                    echo "<option $d_d value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                       $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="radio" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    }elseif($row_cat['type'] == 'checkbox'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="checkbox" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'textarea'){
                                          ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                        <textarea style="height: 34px;" class="form-control no-border-radius" <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'readonly'; ?> <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?><?php echo $cus_val;?></textarea>
                                      </div>
                                </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                        <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'readonly'; ?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%4==0){
//                                        echo ' <div class="clearfix"></div>';
                                    }
							}
                                }
                                ?> 
                            
                              <?php } ?>

                        <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit" name="submit">
                        </div>
						<br>
              </form>
              <script>


       document.getElementById('addsaurav').addEventListener('click', handleFileSelect, false);

function handleFileSelect(evt) {
  var file = document.getElementById("fileToUpload1").files[0];   // ****
  console.log(file);
   const fr = new FileReader();
    fr.readAsArrayBuffer(file);
    fr.onload = (f) => {
      const url = "https://script.google.com/a/macros/borgerp.com/s/AKfycbwfn0xAjrootie99faF1g2z0uRUydY5DSMLKEp-A_AUuYerL79HklwZmaXqGu5bcOv8/exec"; 
      const qs = new URLSearchParams({
        filename: file.name,
        mimeType: file.type,
      });
      fetch(`${url}?${qs}`, {
        method: "POST",
        body: JSON.stringify([...new Int8Array(f.target.result)]),
      })
        // .then((res) => res.json())
        // .then((responseJson) => console.log(responseJson['fileUrl'])
          .then(function(response){ 
  return response.json()})
  .then(function(data)
  {
    console.log(data)

    $("#url_drive").val(data['fileUrl'])
  
}).catch(error => console.error('Error:', error)); 

        // .then(console.log)
        // .catch(console.log);
    };
}

</script>
              </div>



            <?php
        }
        else {
            echo '<br />';
        }
        ?>
        <!----
        <hr>
        
        <h2>Ticket History</h2>
        <?php
              
$qry_tkt_info="select * from support_tkt_trans where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' order by sno DESC";
$rs_tkt_info=mysqli_query($db, $qry_tkt_info);
while($row_tkt_info=mysqli_fetch_array($rs_tkt_info))    
{
      echo "<div class='col-md-12'><div class='row'>"
    ."<label class='control-label col-md-4'><strong>Date :- </strong>".$row_tkt_info['date']."</label>"
    ."<label class='control-label col-md-4'><strong>Assigned To :- </strong>".$row_tkt_info['remark_adder']."</label>"
    ."<label class='control-label col-md-4'><strong>Department :- </strong>".$row_tkt_info['department']."</label>"
    ."<label class='control-label col-md-4'><strong>Priority :- </strong>".$row_tkt_info['level']."</label>"
    ."<label class='control-label col-md-4'><strong>Status :- </strong>".$row_tkt_info['status']."</label>" 
    . "</div></div>";
      

    if($row_tkt_info['file_name']!='')
    {
        $file_name='/support/uploads/'.$row_tkt_info['file_name'];
    echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
}
    echo "<b>Message:</b>";
    echo "<div>".$row_tkt_info['remark']."</div><hr>";
   
}
?>
-->
<!--end code for tab 1-->



                        <hr>
        

</div>



                    <!--tab no 2-->
<!--code start tab2-->                    
<?php

  /*$qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($db, $qry_department) or die (mysqli_error($conn));

      $assign_department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $assign_department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }

  $qry_escalation="select distinct esc_lvl from support_tktdetails where company_id='".$_SESSION['company_id']."' order by esc_lvl";
  $rs_escalation = mysqli_query($db, $qry_escalation) or die (mysqli_error($conn));

      $escalation='';
      while($row_escalation = mysqli_fetch_assoc($rs_escalation))
      {
          $escalation.='<option value="'.$row_escalation['esc_lvl'].'">'.'Level-'.$row_escalation['esc_lvl'].'</option>';
      }

  $qry_user="select distinct userid from customer where email='".$row['cust_id']."' order by userid";
  $rs_user = mysqli_query($db, $qry_user) or die (mysqli_error($conn));

      $user='';
      while($row_user = mysqli_fetch_assoc($rs_user))
      {
          $user.='<option value="'.$row_user['userid'].'">'.$row_user['userid'].'</option>';
      }*/
 require_once('../config.php');


    $qry_tkt="select * from support_tktdetails where tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
    $rs_tkt=mysqli_query($db, $qry_tkt) or die(mysqli_error($conn));
    $row_tkt=mysqli_fetch_array($rs_tkt);

    $tkt_id = $row_tkt['tkt_id'];

    $qry_user="select userid from user where (level='user' or level='admin') and company='".$_SESSION['company']."'";
    $rs_user=  mysqli_query($db, $qry_user);
    $user="";
    while($row_user=  mysqli_fetch_array($rs_user))
    {
       $user .='<option>'.$row_user['userid'].'</option>'; 
    }

   if (isset($_POST['assign'])) {
    // Update the support ticket details
    $qry_updt_tkt = "
        UPDATE support_tktdetails 
        SET assign_to = '".$_POST['assign_to']."', 
            status = 'Assigned', 
            department = '".$_POST['department']."', 
            esc_lvl = '".$_POST['esc_lvl']."' 
        WHERE tkt_id = '".$_POST['id']."'
    ";

    $exe_updt_tkt = mysqli_query($db, $qry_updt_tkt);
		if($exe_updt_tkt){
    visited($_SERVER['REMOTE_ADDR'], 'Assigned:MIS Report Management/Help Desk Report/Assigned Ticket to '.$_POST['assign_to'].' | Ticket ID: '.$_POST['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
}
    // Get the last ticket history record for the specified ticket ID
    $qry_last_record = "
        SELECT id, created_at, total_time 
        FROM ticket_history 
        WHERE tkt_id = '".$_POST['id']."' 
        ORDER BY created_at DESC 
        LIMIT 1
    ";
    $result_last_record = mysqli_query($db, $qry_last_record);
    $last_record = mysqli_fetch_assoc($result_last_record);

  
    $total_time = 0;

    if ($last_record && is_null($last_record['total_time'])) {
        
        $previous_time = strtotime($last_record['created_at']);
        $current_time = time(); // Current timestamp

        
        $created_date = date('Y-m-d', $previous_time);
        $current_date = date('Y-m-d', $current_time);

        if ($created_date == $current_date) {
           
            $total_time = $current_time - $previous_time;
        } else {
       
            $end_of_created_day = strtotime($created_date . ' 23:59:59');
            $diff_created_day = $end_of_created_day - $previous_time;
            $start_of_current_day = strtotime($current_date . ' 00:00:00');
            $diff_current_day = $current_time - $start_of_current_day;
            $total_time = $diff_created_day + $diff_current_day;
        }
        $qry_update_total_time = "
            UPDATE ticket_history 
            SET total_time = '".$total_time."' 
            WHERE id = '".$last_record['id']."'
        ";
        mysqli_query($db, $qry_update_total_time);
    }
    $qry_ticket_history = "
        INSERT INTO ticket_history 
        SET assinee_name = '".$_POST['assign_to']."',
            tkt_id = '".$_POST['id']."',
            company_id = '".$_SESSION['company_id']."',
            created_at = NOW()
    ";
    mysqli_query($db, $qry_ticket_history);
    print "<script>window.location='/admin/support/edit_ticket.php?id=".$_POST['id']."'</script>";
}   


$qry_department1="select department,esc_lvl,assign_to from support_tktdetails where tkt_id='".$_GET['id']."'";
$rs_department1=mysqli_query($db, $qry_department1);
$row_department1=  mysqli_fetch_array($rs_department1);

if($row_department1['esc_lvl']==4)
  {
  $level='Level-4';
  }
  elseif($row_department1['esc_lvl']==3)
  {
  $level='Level-3';
  }
  elseif($row_department1['esc_lvl']==2)
  {
  $level='Level-2';
  }
  elseif($row_department1['esc_lvl']==1 || $row_department1['esc_lvl']==0)
  {
  $level='Level-1';
  }
        
    $qry_department="select DISTINCT department from user where (level='user' or level='admin_right') and company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($db, $qry_department) or die (mysqli_error($conn));
      $department='';
    while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['department'].'">'.$row_department['department'].'</option>';
    }
?>

<script>
function showUser() {
    str = $('#department option:selected').val();
    str = encodeURIComponent(str);

    str1 = $('#esc_lvl option:selected').val();
    str1 = encodeURIComponent(str1);
    
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str+"&r="+str1,true);
        xmlhttp.send();
    
}
</script>
     
 
                    
                    <div class="tab-pane animated fadeInRight" id="assign">
                      <div class="user-profile-content">
                        <div class="col-md-6">
                          <h5><strong>Current</strong> Status</h5>
                          <dl class="dl-horizontal">
                            <dt class="text-left">Assigned Department: </dt>
                            <!--<dd><?php echo $department; ?></dd>-->
                            <dd><?php echo display_department_name($row_department1['department']) ?></dd>
                            <dt>Assigned Escalation</dt>
                            <!--<dd><?php echo "Level-" . $esc_lvl; ?></dd>-->
                            <dd><?php echo $level; ?></dd>
                            <dt>Assigned To</dt>
                            <dd><?php echo display_usernamebyuserid($row_department1['assign_to']); ?></dd>
                          </dl>
                        
                    </div>
<?php

  
?>                      
                        <div class="col-md-6">
                        <form role="form" method="post" action="edit_ticket.php">
                          <!--<form method="post" action="support_ticket_update.php">-->
                              <input type="hidden" name="id" value="<?php echo $row['tkt_id']?>" />
                              <div class="form-group">
                                <label>Select Department</label>
                                  
                                <!--<select class="form-control js-example-diacritics" name="assign_department" required>
                                <option value="">Select Department</option>
                                 <?php echo $assign_department; ?>
                                </select>-->
                                
                                <select name="department" id="department" class="form-control js-example-diacritics"  onchange="updateEscalationOptions();showUser()" required>
                                 <option value="">Select Department</option>
                                    <?= display_department($_SESSION['company_id']); ?>
                                </select>
                              </div>
                              <div class="form-group">
                                <label>Select Escalation Level</label>
                                <!--<select class="form-control js-example-diacritics" name="assign_escalation" required>
                                  <option value="">Select Escalation Level</option>
                                  <?php echo $escalation; ?>
                                </select>-->
                                <select name="esc_lvl" id="esc_lvl" class="form-control js-example-diacritics" onchange="showUser()" required>
                                  <option value="">Select Escalation Level</option>
                                  <option value="4">Level-4</option>
                                  <option value="3">Level-3</option>
                                  <option value="2">Level-2</option>
                                  <option value="1">Level-1</option>
                                </select>
                              </div>
                            <div class="form-group">
                              <label>Select User</label>
                              <!--<select class="form-control js-example-diacritics" name="assign_user">
                                <option value="">Select User</option>
                                <?php echo $user; ?>
                              </select>-->


                              <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
                              <select name="assign_to" id="assign_to" class="form-control js-example-diacritics" required>
                                    <option value="">Select User</option>
                                    <!--<?php echo $user; ?>-->
                                </select>
                            </div>
                              <div class="form-group">
                                <input class="btn btn-primary no-border-radius" value="Assign" type="submit" name="assign">
                              </div>
                          </form>

                        </div>
                        <h2>User Assigned</h2>


<?php
              
$qry_tkt_info1="select * from support_tkt_trans where tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."' order by sno DESC";

$rs_tkt_info1=mysqli_query($db, $qry_tkt_info1);

while($row_tkt_info1=mysqli_fetch_array($rs_tkt_info1))    
{
	
	$qry_info_support= "select * from support_tktdetails where tkt_id='$tkt_id'";
	$qry_user_det= mysqli_query($db,$qry_info_support);
	$detsupport= mysqli_fetch_assoc($qry_user_det);
	
	
	
	 $qry_name121 = "select name,display_username from user where userid='".$detsupport['assign_to']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name121 = mysqli_query($conn, $qry_name121);
	$row_name121 = mysqli_fetch_array($rs_name121);  


   $qry_name1231 = "select name from customer where sno='".$detsupport['assign_to']."' AND company_id = '".$_SESSION['company_id']."'";
  $rs_name1231= mysqli_query($conn, $qry_name1231);
  $row_name1231 = mysqli_fetch_array($rs_name1231);
  
  
  if($row_name121['display_username']!=''){
		$assign_to=  $row_name121['display_username'];
	}
	elseif($row_name1231['name']!=''){
		$assign_to= $row_name1231['name'];  
	}
	else{
		$assign_to= '--';     
	}
	
	
	$qry_name12 = "select name,display_username from user where sno='".$row_tkt_info1['ticket_add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name12 = mysqli_query($conn, $qry_name12);
	$row_name12 = mysqli_fetch_array($rs_name12);  


   $qry_name123 = "select name from customer where sno='".$row_tkt_info1['ticket_add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  $rs_name123 = mysqli_query($conn, $qry_name123);
  $row_name123 = mysqli_fetch_array($rs_name123);
  
  if($row_name12['display_username']!=''){
		$add_by=  $row_name12['display_username'];
	}
	elseif($row_name123['name']!=''){
		$add_by= $row_name123['name'];  
	}
	else{
		$add_by= '--';     
	}
	
  
  echo "<b>Created By: </b>".$add_by."<br>";  
    echo "<b>Assigned Date: </b>".formatDateByCompany($row_tkt_info1['date'])."<br>";
    echo "<b>Assigned To: </b>".$assign_to."<br>";
    echo "<b>Assigned Department: </b>".display_department_name($row_tkt_info1['department'])."<br>";
    echo "<b>Priority: </b>".display_priority_name($detsupport['level'])."<br>";
    echo "<b>Status: </b>".$detsupport['status']."<hr>";
    
    //echo "<br><pre>".$row_tkt_info1['remark']."</pre>";
}
?>         
              
                        <ul class="media-list">
                          <li class="media">
                            
                          </li>
                        </ul>
						<div class="table">
					<table class="table" style="border-collapse: collapse;">
					<thead>     
					<tr>
					<th>S.no</th>
					<th>Assinee Name</th>
					<th>Total Time</th>
					</thead>
					</tr>
					<tbody>
					<?php 
					$qry_tkt_histroy="select * from ticket_history where tkt_id='".$_GET['id']."'";
					$rows_qry= mysqli_query($db,$qry_tkt_histroy);
					$sno=1;
					while($row= mysqli_fetch_assoc($rows_qry)){
						$total_seconds= $row['total_time'];
						if(!empty($total_seconds)){
						$formatted_time = gmdate("H:i:s", $total_seconds);
						}
						else{
							$formatted_time='00:00:00';
						}
						$qry_user_det= "select name,display_username from user where userid='".$row['assinee_name']."'";
						$user_info= mysqli_query($db,$qry_user_det);
						$user_name= mysqli_fetch_assoc($user_info);
					?>
					<tr>
					<td><?= $sno++?></td>
					<td><?= $user_name['display_username']?></td>
					 <td><?= $formatted_time ?></td>
					</tr>
					<?php 
					
					}
					
					?>
					</tbody>
					</table>
					</div>
                      </div>
                    </div>
					
					
                    <!--tab no 3-->   
                    <div class="tab-pane animated fadeInRight" id="attachment">
                      <div class="user-profile-content">
                       
                          </div>

                            
                          <h2><strong>Attachment</strong> List</h2>
                          <div class="table-responsive">
                            <table class="table table-hover table-striped">
                              <thead>
                                <tr>
                                  <th>Uploaded by</th>
                                  <th>Title</th>
                                  <th>Description</th>
                                  <th>File</th>
                                  <th>Date &amp; Time</th>
                                  
                              </thead>
							  </tr>
                              <tbody>
                                
                                  
                                 <?php   
$qry_tkt="select * from support_tktdetails where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_tkt=mysqli_query($db,$qry_tkt) or die(mysqli_error($db));
$row_tkt=mysqli_fetch_array($rs_tkt);


								 
$qry_tkt_info="select * from support_tkt_trans where tkt_id='".$_GET['id']."' and file_name<>'' and company_id='".$_SESSION['company_id']."' order by sno DESC";
$rs_tkt_info=mysqli_query($db,$qry_tkt_info);
while($row_tkt_info=mysqli_fetch_array($rs_tkt_info))    
{
    echo "<tr><td>".$row_tkt_info['remark_adder']."</td><td>".$row_tkt['subject']."</td><td>".$row_tkt_info['remark']."</td>";
    echo "<b>Priority: ".display_priority_name($row_tkt_info['level']).", Status: ".$row_tkt_info['status']."</b>";
	
	$file_name = $row_tkt_info['file_name'];
    if (!empty($file_name)) {
        if ($file_name[0] === "h") {
          
            $file_url = $file_name;
        } else {
            
            $local_path = '/support/uploads/' . $file_name;
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . $local_path)) {
                $file_url = $local_path;
            } else {
                
                $file_url = 'https://app.goodpickborg.com/support/uploads/' . $file_name;
            }
        }
        echo "<td><a href='$file_url' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
    }
   
    echo "<td>".$row_tkt_info['date']."</td></tr>";
}
?>
                                  
                                 
                                
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>                 
                  </div>
                </div> 
</div>
              </div>
        </section>
      </div>

<!---- Ticket History Popup ------->
      <section class="ticketHistoryPopup" id="ticketHistoryPopup">
      <div class="box box-primary">
        <div class="box-header">
          <div class="caption pull-left">
            <h4 class="box-title">Ticket History</h4>
          </div>
          <div class="caption pull-right">
            <span onclick="openTicketHistory()" class="fa fa-times-circle-o fa-2x ticket-cross"></span>
          </div>
        </div>
      <div class="box-body">
      
        <?php
              
$qry_tkt_info="select * from support_tkt_trans where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' order by sno DESC";
$rs_tkt_info=mysqli_query($db, $qry_tkt_info);
while($row_tkt_info=mysqli_fetch_array($rs_tkt_info)) {
  ?>
  <h4><b><?=$row_tkt_info['remark_adder'];?> (<?=$row_tkt_info['department'];?>)</b> Says at <?=$row_tkt_info['date'];?>, status - <b><?=$row_tkt_info['status'];?></b>, with <?=display_priority_name($row_tkt_info['level']);?> Priority.</h4>
  <?php
      /*echo "<div class='col-md-12'><div class='row'>"
    ."<label class='control-label col-md-4'><strong>Date :- </strong>".$row_tkt_info['date']."</label>"
    ."<label class='control-label col-md-4'><strong>Assigned To :- </strong>".$row_tkt_info['remark_adder']."</label>"
    ."<label class='control-label col-md-4'><strong>Department :- </strong>".$row_tkt_info['department']."</label>"
    ."<label class='control-label col-md-4'><strong>Priority :- </strong>".$row_tkt_info['level']."</label>"
    ."<label class='control-label col-md-4'><strong>Status :- </strong>".$row_tkt_info['status']."</label>" 
    . "</div></div>";*/
    
     if ($row_tkt_info['file_name'][0] == "h"){
       echo "<td><a href='".$row_tkt_info['file_name']."' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
     } else{

    if($row_tkt_info['file_name']!=''){
        $file_name='/support/uploads/'.$row_tkt_info['file_name'];
        echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
    }
  }
    //echo "<b>Message:</b>";
    echo "<span class='head_border'>______________</span>";
    echo "<div>".$row_tkt_info['remark']."</div><hr>";
   
}
?>
</div>
      </section>
<!---- Ticket History Popup ------->
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>


<?php
}

	 ?>


   <!--<script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('remark', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>-->
	
	<script type="text/javascript">
  $(document).ready(function() {
      $('.summernote').summernote({
          height: 200
      });
  });
</script>

    <?php
        $group_name = 'Service Team';
    ?>
<script type="text/javascript">
    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
	//&group_name=<?php //echo $group_name;?>
</script>

<script type="text/javascript">
  function selectTemplate(temp_id){
    var temp_id = temp_id;
    window.location.assign('edit_ticket.php?id=<?=$_GET['id']?>&temp='+temp_id);
  }
</script>

<script type="text/javascript">
/*function add_task(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=1200,height=750,resizable=yes,scrollbars=yes");
}*/
/*function view_task(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=1200,height=750,resizable=yes,scrollbars=yes");
}*/
function view_ticket_history(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=1200,height=750,resizable=yes,scrollbars=yes");
}

function openInNewTabb(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 750; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1000; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

    window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
}
</script>


<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  function openTicketHistory(){
    var x = document.getElementById("ticketHistoryPopup");
    if (x.style.display === "block") {
      $("#ticketHistoryPopup").slideUp("slow");
	  $(window).scrollTop(0);
    } else {
      $("#ticketHistoryPopup").slideDown("slow");
	  $(window).scrollTop(0);
    }
  }

  
</script>



<script>
function updateEscalationOptions() {
  const departmentSelect = document.getElementById('department');
  const escalationSelect = document.getElementById('esc_lvl');
  const selectedDepartment = departmentSelect.options[departmentSelect.selectedIndex].text;
  if (selectedDepartment === 'Service') {
    if (!Array.from(escalationSelect.options).some(option => option.value === "Help Desk Co-ordinator")) {
      const helpDeskOption = document.createElement('option');
      helpDeskOption.value = "5";
      helpDeskOption.text = "Help Desk Co-ordinator";
      escalationSelect.appendChild(helpDeskOption);
    }
  } else {
    Array.from(escalationSelect.options).forEach(option => {
      if (option.value === "5") {
        escalationSelect.removeChild(option);             
      }
    });
  }
}
</script>


