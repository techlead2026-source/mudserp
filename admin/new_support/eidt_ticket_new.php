<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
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
  $date = $row['date'];
  $level = $row['level'];
  $esc_lvl = $row['esc_lvl'];
  $status = $row['status'];
  $service = $row['service'];
  $category = $row['category'];
  $status = $row['status'];
  $assign_to_caller = $row['assign_to'];

  $qry_name = "select name, userid, contact from customer where email='".$row['cust_id']."'";
  $rs_name = mysqli_query($db, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  $contact_phone = $row_name['contact'];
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
            $url = $SITE_URL.'task/add_task.php?s_id='.$tkt_id; 
            $url_all = $SITE_URL.'task/task_list.php?p=1&s_id='.$tkt_id; 
            $url_checklist = $SITE_URL.'task/checklist-task.php?u_s_id='.$tkt_id; 
            ?>
            <a href="javascript:add_task('<?php echo $url ?>')" title="Click To Backend Team Collabration" id="btn btn-default btn-xs" class="btn btn-default btn-xs" title="Add Task"> <i class="fa fa-plus" aria-hidden="true"></i> Backend Team Collabration</a>

            <!--<a  href="<?php echo $url_checklist; ?>" title='Click To add check list Task' id='btn btn-default btn-xs' class='btn btn-default btn-xs' title='check list Task'> <i class='fa fa-plus' aria-hidden='false'></i></a>-->

            <a  href="javascript:view_task('<?php echo $url_all ?>')" title='Click To View Task' id='btn btn-default btn-xs' class='btn btn-default btn-xs' title='View Task'> <i class='fa fa-tasks' aria-hidden='true'></i></a>
          </div>
          <div class="pull-right">
            
          </div>
        </section>
<form method="post" action="edit_ticket.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />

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
                    <span class="badge badge-success"><?php echo $date; ?></span>
                    Generated On
                    </li>
                    <li class="list-group-item">
                    <span class="badge label-info"><?php echo get_user_name($row['add_by'],$conn); ?></span>
                    Add On
                    </li>
                    <li class="list-group-item">
                    <span class="label label-sm label-warning pull-right"><?php echo $level; ?></span>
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
                 <input type="hidden" name="id" value="<?php echo $row['tkt_id']; ?>">
                      <div class="form-group">
                        <label for="ticket_status" class="control-label col-sm-3">Status</label>
                        <div class="col-sm-9">
                     
                      <select title="Status" tabindex="-1" class="form-control js-example-diacritics" placeholder="Select Status" onchange="this.form.submit()" id="ticket_status" name="ticket_status" >
                        <option><?php echo $row['status']; ?></option>
                        <option value="In Progress">In Progress</option>
                        <option value="Customer Pending">Customer Pending</option>
                        <option value="Rejected">Rejected</option>
                       <!-- <option value="Pending Tickets">Pending Tickets</option> -->
                        <option value="Hold">Hold</option>
                        <option value="Resolved">Resolved</option>
                        <option value="Closed">Closed</option>
                      </select>
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
                      
                    </form>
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

                      <option><?php echo $row['level']; ?><br /></option>
                        <option value="Critical">Critical</option>
                          <option value="High">High</option>
                          <option value="Medium">Medium</option>
                          <option value="Low">Low</option>
                          <option value="Very Low">Very Low</option>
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
            
            $url1 = 'https://v1app.borgerp.com/admin/support/view_ticket_history.php?id='.$id; 
            
            ?>
           
					
                   
			<!--	<a href='<?php echo $page_link; ?>view_ticket_history.php?id=<?php echo $id ?>' 
					onclick='window.open("<?php echo $page_link; ?>view_ticket_history.php?id=<?php echo $id ?>", "newwindow", "width=950,height=2000"); return false;'>
                     <i class="fa fa-eye"></i>Open Ticket History</a>-->
					 
					 <div class="caption pull-right">
					  <a href="javascript:view_ticket_history('<?php echo $url1 ?>')" title="Click To View Ticket History" id="" class="" title=""><i class="fa fa-eye"></i> Open Ticket History</a>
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
elseif ($_FILES["fileToUpload"]["size"] > 500000) {
    //echo "Sorry, your file is too large.";
    echo "<script>alert('Sorry, your file is too large 4 KB.'); history.back();</script>";
    $uploadOk = 0;
}
// Allow certain file formats
if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
}
elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" && $imageFileType != "zip" && $imageFileType != "rar" ) {
    //echo "Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.";
    echo "<script>alert('Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.'); history.back();</script>";
    $uploadOk = 0;
}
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
    
    $qry_updt_tkt="update support_tktdetails set status='Customer Pending', level='".$_POST['level']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($db, $qry_updt_tkt);
    
    if($row_tkt['assign_to']=='Not Assigned')
    {
    $qry_updt_tkt="update support_tktdetails set assign_to='".$_SESSION['user_id']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($db, $qry_updt_tkt);
    }
    
    $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,status,level,remark,remark_adder,company_id) values('".$_POST['id']."','".$row_tkt['cust_id']."','".$row_tkt['department']."','Customer Pending','".$_POST['level']."','".mysqli_real_escape_string($db,$_POST['remark'])."','".$row_name['name']."','".$_SESSION['company_id']."')";
    $exe_qry_tkt=mysqli_query($db, $qry_tkt_trans);
    
    
    $qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$row_tkt['cust_id']."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
    
     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
        $qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
$exe_update=$conn->query($qry_update);





echo '<script>
const form = `<input name="file" id="uploadfile" type="file">`;
 
   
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

print_r($_FILES);

echo "string";



             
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

$subject = "Ticket Id-".$_POST['id']." # ".$row_tkt['subject'];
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
								
                                  $qrytrans="select * from tbl_sev_template WHERE company_id = '".$_SESSION['company_id']."' order by id DESC Limit 15";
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
                                  <option id="lev_sel"><?php echo $row_tkt['level']; ?><br /></option>
                                  <option>Critical</option>
                                  <option>High</option>
                                  <option>Medium</option>
                                  <option>Low</option>
                                  <option>Very Low</option>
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
                        <label> Attach File:</label>

                         <input  type="file" name="fileToUpload" id="fileToUpload1">
          <br>
           <span id="addsaurav" >Upload Drive</span>

            <br><br>
           <input type="text" class="form-control" name="url_drive" id="url_drive">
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
                                while($row_cat = mysqli_fetch_assoc($rscat))
                                { $ipi++;
                                $v_id =$row_cat['col_order'];



                                  $cus_val =$row_tkt['extra_col'.$v_id];
                                //       print_r($cus_val);


                                // die;
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>"  >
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
                                        <textarea style="    height: 34px;" class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?><?php echo $cus_val;?></textarea>
                                      </div>
                                </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                        <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%4==0){
//                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                ?> 
                            
                              <?php } ?>
							   </div>
							   
							   
							  <style>
							  .feedback-container {
  background-color: #fff;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
  border-radius: 4px;
  font-size: 90%;
  margin-top:100px;
  text-align: center;
  padding: 30px; max-width: 600px;
}
.feedback-container strong {
  line-height: 20px;
}
.ratings-container {
  display: flex;
  margin: 20px 0;
}   
.rating {
  flex: 1;
  cursor: pointer;
  padding: 20px;
  margin: 10px 5px;
}
.rating:hover, .rating.active {
  border-radius: 4px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
.rating img {
  width: 40px;
}
.rating small {
  color: #555;
  display: inline-block;
  margin: 10px 0 0;
}
.rating:hover small,.rating.active small {
  color: #111;
}
.btn1 {
  background-color: #302d2b;
  color: #fff;
  border: 0;
  border-radius: 4px;
  padding: 12px 30px;
  cursor: pointer;
}
.btn1:focus {
outline: 0;
}
.btn1:active {
transform: scale(0.98);
}
.fa-heart {
  color: red;
  font-size: 30px;
  margin-bottom: 10px;
}
							  </style>
							  
							  
							  <div id="feedback" class="feedback-container">
    <strong>How satisfied are you with our <br/> customer support service?</strong>
      <div class="ratings-container">
        <div class="rating">
          <img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-17.png" alt="">
          <small>unsatisfied</small>
        </div>
        <div class="rating"><img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-3.png" alt=""/>
          <small>Neutral</small>
        </div>
        <div class="rating"><img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-30.png" alt=""/>
          <small>Happy</small>
        </div>
      </div>
	  <label for="feedback-textarea">Your Feedback</label>
  <textarea id="feedback-textarea" class="form-control" placeholder="Please share any comments or suggestions about our customer support."></textarea>

      <!-- <button class="btn1" id="send" style="margin-top:10px">Send Review</button> -->
    </div>

                        <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit" name="submit">
                       
						<br>
              </form>
			  
			  
			  
              <script>

//feedback form click name			  
    const ratings = document.querySelectorAll('.rating');
    const feedbackTextarea = document.getElementById('feedback-textarea');

    ratings.forEach(rating => {
        rating.addEventListener('click', function() {
            ratings.forEach(r => r.classList.remove('active'));
            this.classList.add('active');
            const ratingText = this.querySelector('small').innerText;
            feedbackTextarea.value = ratingText;
        });
    });

//end feedback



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

    if(isset($_POST['assign']))
    {
   

    $qry_updt_tkt="update support_tktdetails set assign_to='".$_POST['assign_to']."', status='Assigned', department='".$_POST['department']."', esc_lvl='".$_POST['esc_lvl']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($db, $qry_updt_tkt);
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
                            <dd><?php echo $row_department1['department'] ?></dd>
                            <dt>Assigned Escalation</dt>
                            <!--<dd><?php echo "Level-" . $esc_lvl; ?></dd>-->
                            <dd><?php echo $level; ?></dd>
                            <dt>Assigned To</dt>
                            <dd><?php echo get_user_name_1($row_department1['assign_to'],$conn); ?></dd>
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
                                
                                <select name="department" id="department" class="form-control js-example-diacritics"  onchange="showUser()" required>
                                 <!--<option value="">Select Department</option>-->
                                  <?php echo department_list($db,$_SESSION['company_id']); ?>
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
  
    echo "<b>Assigned Date: </b>".$row_tkt_info1['date']."<br>";
    echo "<b>Assigned To: </b>".$row_tkt_info1['remark_adder']."<br>";
    echo "<b>Assigned Department: </b>".$row_tkt_info1['department']."<br>";
    echo "<b>Priority: </b>".$row_tkt_info1['level']."<br>";
    echo "<b>Status: </b>".$row_tkt_info1['status']."<hr>";
    
    //echo "<br><pre>".$row_tkt_info1['remark']."</pre>";
}
?>         
              
                        <ul class="media-list">
                          <li class="media">
                            
                          </li>
                        </ul>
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
    echo "<b>Priority: ".$row_tkt_info['level'].", Status: ".$row_tkt_info['status']."</b>";
    if ($row_tkt_info['file_name'][0] == "h"){
       echo "<td><a href='".$row_tkt_info['file_name']."' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
     } else{
         if($row_tkt_info['file_name']!='')
        {
            $file_name='/support/uploads/'.$row_tkt_info['file_name'];
        echo "<td><a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
    }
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
  <h4><b><?=$row_tkt_info['remark_adder'];?> (<?=$row_tkt_info['department'];?>)</b> Says at <?=$row_tkt_info['date'];?>, status - <b><?=$row_tkt_info['status'];?></b>, with <?=$row_tkt_info['level'];?> Priority.</h4>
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
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1&group_name=<?=$group_name;?>",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>

<script type="text/javascript">
  function selectTemplate(temp_id){
    var temp_id = temp_id;
    window.location.assign('edit_ticket.php?id=<?=$_GET['id']?>&temp='+temp_id);
  }
</script>

<script type="text/javascript">
function add_task(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=600,height=750,resizable=yes,scrollbars=yes");
}
function view_task(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=1260,height=750,resizable=yes,scrollbars=yes");
}
function view_ticket_history(task_url){
    var task_url = task_url;
    window.open(task_url,"template","width=950,height=750,resizable=yes,scrollbars=yes");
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


