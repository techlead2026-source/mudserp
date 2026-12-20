<style>
  td{
    text-align: center;
  }
  
    .ck-editor__branding {
        display: none;
    }
	.ck .ck-powered-by{
		display:none;
	}

</style>
	<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.2/ckeditor5.css">
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
       $menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		// ==============================================================//
// print_r($_POST);
// die;

  $all_country="select * from all_countries order by name";
      $rs_country = mysqli_query($conn, $all_country) or die (mysqli_error($conn));

      $country_name='';
      while($row_country = mysqli_fetch_assoc($rs_country))
        {
            $country_name.='<option value="'.$row_country['name'].'">'.$row_country['name'].'</option>';
        } 

    if (isset($_POST['stage_status'])) {
      $custom_data = $_POST['stage_s'];


      $sql_ticket = "select * from stage_master_status where cust_id = '".$_GET['id']."' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row = mysqli_fetch_array($data);
  if ($row) {
    # code...
  
      $qry_update="update stage_master_status set stage1='".$custom_data."' where cust_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
        $exe_update=$conn->query($qry_update);
}else{
       $query ="INSERT INTO stage_master_status(stage1,company_id,cust_id) VALUES ('".$custom_data."', '".$_SESSION['company_id']."','".$_GET['id']."')";
          $rstran = mysql_query($query, $db) or die (mysql_error($db));
}
          // die;
      # code... 
    }

 if (isset($_POST['del'])) {

    $protransv="delete from ros_stage1 where sno='".$_POST['stage_id']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
          

      visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Agreement /Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'edit_ticket.php?id=".$_GET['id']."''</script>"; 
         # code...
       }     

if (isset($_POST['stage2'])) {


   $qry_update="update ros_stage1 set approved_status='1' where sno='".$_POST['stage_id']."' and company_id='".$_SESSION['company_id']."'";
        $exe_update=$conn->query($qry_update);
            // print "<script>window.location='/admin/support/edit_ticket.php?id=".$_GET['id']."'</script>";
  # code...
}
    // IVR Accounts
    $acc_activate="0";
    $deskphone="";
    $authcode = "";
    $ivr_acc_type = "";
    $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
      $acc_activate = $info['acc_activate'];
      $deskphone = $info['deskphone'];
      $authcode = $info['authcode'];
      $ivr_acc_type = $info['acc_type'];
    }
         
	?>
  <?php

  $id = $_GET['id'];

  $sql_ticket = "select * from support_tktdetails where tkt_id = '$id' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row = mysqli_fetch_array($data);
  
  if ($row['sub_ticket']) {
    # code...
    if ($row['sub_ticket'] == ' A') {
          $sub_ticket = $row['tkt_id'].$row['sub_ticket'];
          // $tkt_id = $row['tkt_id'];
    }else{

     $sub_ticket = $row['sub_ticket'];
     // $tkt_id = $row['tkt_id'];
    }
  }else{
     $sub_ticket = $row['tkt_id'];
  }

  // $sub_ticket = $row['sub_ticket'];
  $tkt_id = $row['tkt_id'];
  $subject = $row['subject'];
  $department = $row['department'];
  $date = $row['date'];
  $level = $row['level'];
  $esc_lvl = $row['esc_lvl'];
  $status = $row['status'];
  $service = $row['service'];
  $email_id = $row['cust_id'];
  $category = $row['category'];
  $status = $row['status'];
  $assign_to_caller = $row['assign_to'];
 
  $qry_name = "select name, userid, contact from customer where email='".$row['cust_id']."'";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
  $contact_phone = $row_name['contact'];
//  $service  = $row_name['service '];


// === Assignee No ====
$caller_no="";
$qrytrans_11 = "select mobile from user where userid='".$assign_to_caller."' AND company_id = '".$_SESSION['company_id']."' limit 1";
$rstrans_11 = mysql_query($qrytrans_11, $db) or die(mysql_error($db));
while ($user_data1 = mysql_fetch_array($rstrans_11)) {
    $caller_no = $user_data1['mobile'];
}
// === Assignee No. #END ===

  ?>


<!----------------------- Start : Your page Content ----------------------->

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

        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-3">
              <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Ticket ID: <?php echo $sub_ticket; ?></h4>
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
                        <a onclick="return confirm('Are you sure you want to place a call?');" href="tata_support_outgoing.php?agent_no=<?=$caller_no?>&destination_number=<?=substr($contact_phone, -10);?>&api=<?=$authcode;?>&id=<?=$_GET['id']?>&urls=service" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
                      <?php } else {
                        echo '<a class="text-primary" data-toggle="tooltip" data-placement="top" title="Ticket not Assigned Yet" href="#"><i class="fa fa-volume-control-phone"></i>'.$contact_phone.'</a>';
                      }
                    } else if($ivr_acc_type == '1'){
                      // Caller Desk
                      if(!empty($caller_no)){ ?>
                        <a onclick="click_to_call('<?=$caller_no;?>', '<?=substr($contact_phone, -10)?>')" class="text-primary" data-toggle="tooltip" data-placement="top" title="Click to Call" href="#"><i class="fa fa-volume-control-phone"></i> <?=$contact_phone;?></a>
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
                  <h6><strong>Email ID:</strong> <?php echo $email_id; ?></strong></h6>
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
                        <option value="Super Prime">Super Prime</option>
                          <option value="Prime">Prime</option>
                          <option value="Regular">Regular</option>
                          <option value="Associate">Associate</option>
                         <!-- <option value="Very Low">Very Low</option>-->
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
                      <h4 class="box-title">Update Ticket Country/State</h4>
                    </div>
                  </div>
                  <div class="box-body">
  
    
                    <form method="POST" action="support_ticket_update.php" accept-charset="UTF-8" role="form2" class="ticket-status-form form-horizontal" name="cntry" id="cntry">
                        <input type="hidden" name="id" value="<?php echo $row['tkt_id'];?>">
                      <div class="form-group">
                        <label for="country_status" class="control-label col-sm-3">Country</label>
                        <div class="col-sm-9">
                      <select title="Country" tabindex="-1" class="form-control js-example-diacritics" onchange="getstate(this.value)" placeholder="Select Country" id="countryss" name="country_name">

                      <option><?php echo $row['country_name']; ?><br /></option>
                        <?php echo $country_name?>
                        
                      </select>
                       
                        </div>
                      </div>
					  
					  
					   <div class="form-group">
                        <label for="country_status" class="control-label col-sm-3">State</label>
                        <div class="col-sm-9">
                      <select title="state" tabindex="-1" class="form-control js-example-diacritics" placeholder="Select State" id="statess" name="state_name">

                      <option><?php echo $row['state_name']; ?><br /></option>
                        
                        
                      </select>
                       
                        </div>
                      </div>
                      
                   </form>

                  </div>
                </div>
				
              </div>
			  
			  <script>
function getstate(countryName){
	
		
        if (countryName) {
            $.ajax({
                url: 'get_states.php',
                type: 'GET',
                data: { country: countryName },
                success: function(response) {
                    $('#statess').html(response);
                },
                error: function() {
                    console.error('Failed to fetch states.');
                }
            });
        } else {
            $('#statess').html('<option value="">Select State</option>');
        }
}

document.addEventListener('DOMContentLoaded', function() {
  const countrySelect = document.getElementById('countryss');
  const stateSelect = document.getElementById('statess');

  function checkAndSubmitForm() {
    if (countrySelect.value && stateSelect.value) {
      document.getElementById('cntry').submit();
    }
  }

  countrySelect.addEventListener('change', function() {
    getstate(this.value);
  });

  stateSelect.addEventListener('change', checkAndSubmitForm);
});

</script>




              <div class="col-md-9">
                <!--<div class="box-info full">-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title"> Ticket Details</h4>
                    </div>
                    <div class="caption pull-right">
                    <span onclick="openTicketHistory()" class="fa fa-eye ticket-cross open_ticket_btn"> Open Ticket History</span>
                    </div>
                  </div>
                <div class="box-body">
                  <ul class="nav nav-tabs nav-justified">
                    <li class="active"><a href="#detail" data-toggle="tab"><i class="fa fa-arrows"></i> Detail</a></li>
                    <li class=""><a href="#assign" data-toggle="tab"><i class="fa fa-plus"></i> Assign</a></li>
                    <li><a href="#attachment" data-toggle="tab"><i class="fa fa-paperclip"></i>Stage 1</a></li>
                    <!--  <li><a href="#stage2" data-toggle="tab"><i class="fa fa-paperclip"></i> Stage 2</a></li> -->
                  </ul>
                  <div class="tab-content">
<!--start code tab1-->
<?php

if(isset($_POST['stage1'])) {








    $target_dir = "../../stage1/";


    // print_r($target_dir);
  $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
  $uploadOk = 1;
  $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

  if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
    }
    elseif ($_FILES["fileToUpload"]["size"] > 500000) {
        //echo "Sorry, your file is too large.";
        echo "<script>alert('Sorry, your file is too large.'); history.back();</script>";
        $uploadOk = 0;
    }
    //Allow certain file formats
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
    

      $date = date('Y-m-d H:i:s');

   $qry_tkt_trans="insert into ros_stage1 (approved_by,c_id,description,status,created_at,title,company_id) values('".$_SESSION['user']."','".$_GET['id']."','".$_POST['description']."','1','".$date."','".$_POST['title']."','".$_SESSION['company_id']."')";
    $exe_qry_tkt=$conn->query($qry_tkt_trans);

      $tkt_tid = $conn->insert_id;

     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);



    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name) && !empty($_FILES)) {
        
        $qry_update="update ros_stage1 set file='".$file_name."' where sno='".$tkt_tid."' and company_id='".$_SESSION['company_id']."'";
        $exe_update=$conn->query($qry_update);
         // print "<script>window.location='/admin/support/edit_ticket.php?id=".$_GET['id']."'</script>";
   
             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }


  }

}








?>

                    <!--tab no 1-->
                    <div id="detail" class="tab-pane animated fadeInRight active">
<?php
        if($row_tkt['status']!='Closed')
        {
        ?>
            <form role="form3" method="post" action="edit_ticket.php" enctype="multipart/form-data" name="details">
          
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
                          <label>Ticket Priority Level</label>
                              <select name="level" class="form-control js-example-diacritics" required>
                                  <option id="lev_sel"><?php echo $row_tkt['level']; ?><br /></option>
                           <option>Super Prime</option>
                      <option>Prime</option>
                      <option>Regular</option>
                      <option>Associate</option>
                              </select>
                          </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Select Template</label>
                              <select name="template" class="form-control" onchange="selectTemplate(this.value)">
                                  <option value="">Select Template</option>
                                  <?php
                                  $qrytrans="select * from tbl_sev_template WHERE company_id = '".$_SESSION['company_id']."' order by id DESC";
                                  $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));
                                  while ($rowT = mysqli_fetch_array($rstrans))
                                  {
                                  ?>
                                  <option <?php if($_GET['temp'] == $rowT['id']){ echo "selected"; } ?> value="<?=$rowT['id'];?>"><?=$rowT['name'];?></option>
                                  <?php } ?>
                              </select>
                          </div>
                      </div>
                  </div>


                   <label>Message Reply</label>
                      <?php if( !empty($_GET['temp']) ){ 
                        $qrytransv="select content from tbl_sev_template where id='".$_GET['temp']."'";
                        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                        $rowtransv1 = mysql_fetch_array($rstransv);
                      ?>
                        <textarea name="remark" id="remark" class="form-control" placeholder="Enter Message" rows="7"><?=$rowtransv1['content'];?></textarea>
                      <?php } else { ?>
                        <textarea name="remark" id="remark" class="form-control" placeholder="Enter Message" rows="7"></textarea>
                      <?php } ?>
                        <div class="form-group relative">
                        <label> Attach File (Max 4KB File):</label>

                        <input type="file" name="fileToUpload" id="fileToUpload">
                        </div>
                       
                               <?php

                  $qrytransv="select * from add_ticket_information where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
      if($rowre){
         // print_r($rowre); 




                                $qrycat =
                                    "select * from add_ticket_information where company_id='" .
                                    $_SESSION["company_id"] .
                                    "' order by col_order asc";
                                 $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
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
                                        <textarea style="height: 34px;" class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?><?php echo $cus_val;?></textarea>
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
 <div class="form-group fl-wd" >
                        <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit" name="submit">
                        </div>
						<br>
              </form>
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
$rs_tkt_info=mysqli_query($conn, $qry_tkt_info);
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
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $assign_department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $assign_department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }

  $qry_escalation="select distinct esc_lvl from support_tktdetails where company_id='".$_SESSION['company_id']."' order by esc_lvl";
  $rs_escalation = mysqli_query($conn, $qry_escalation) or die (mysqli_error($conn));

      $escalation='';
      while($row_escalation = mysqli_fetch_assoc($rs_escalation))
      {
          $escalation.='<option value="'.$row_escalation['esc_lvl'].'">'.'Level-'.$row_escalation['esc_lvl'].'</option>';
      }

  $qry_user="select distinct userid from customer where email='".$row['cust_id']."' order by userid";
  $rs_user = mysqli_query($conn, $qry_user) or die (mysqli_error($conn));

      $user='';
      while($row_user = mysqli_fetch_assoc($rs_user))
      {
          $user.='<option value="'.$row_user['userid'].'">'.$row_user['userid'].'</option>';
      }*/
 require_once('../config.php');


    $qry_tkt="select * from support_tktdetails where tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
    $rs_tkt=mysqli_query($conn, $qry_tkt) or die(mysqli_error($conn));
    $row_tkt=mysqli_fetch_array($rs_tkt);

    $tkt_id = $row_tkt['tkt_id'];

    $qry_user="select userid from user where (level='user' or level='admin') and company='".$_SESSION['company']."'";
    $rs_user=  mysqli_query($conn, $qry_user);
    $user="";
    while($row_user=  mysqli_fetch_array($rs_user))
    {
       $user .='<option>'.$row_user['userid'].'</option>'; 
    }

    if(isset($_POST['assign']))
    {
		
		$qrytransv = "select * from stage_email_template where template_name = 'INTERO MAIL'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    $get_template = mysql_fetch_assoc($rstransv1);
					
					$qrytrans_tkt="select * from support_tktdetails where tkt_id='".$_POST['id']."'";

$rstrans_tkt = mysqli_query($conn, $qrytrans_tkt) or die (mysqli_error($conn));
$row_tkt = mysqli_fetch_array($rstrans_tkt);

  if ($row_tkt['sub_ticket']) {
    # code...
    if ($row_tkt['sub_ticket'] == ' A') {
          $tkt_id = $row_tkt['tkt_id'].$row_tkt['sub_ticket'];
    }else{

     $tkt_id = $row_tkt['sub_ticket'];
    }
  }else{
     $tkt_id = $row_tkt['tkt_id'];
  }
  
  $qry_name = "select name, userid,contact from customer where email='".$row_tkt['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $assign_to = $_POST['assign_to'];
					  
					  $qry_user = "select display_username,email,ivr_mobile from user where userid='$assign_to' AND company_id='527'";
					  $rs_user = mysql_query($qry_user,$db);
					  $row_user = mysql_fetch_assoc($rs_user);
					   $name = $row_user['display_username'];
					  $email = $row_user['email'];
					  $ivr_mobile = $row_user['ivr_mobile'];
    
               $vars = array(
                '{$ticket_id}'       => $tkt_id,
                '{$name}'        => $row_name['userid'],
                '{$RM_Name}'        => $name,
                '{$RM_Email}'        => $email,
                '{$RM_Contact}'        => $ivr_mobile,
                
              );

//echo $get_template['text']; die;
                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
				  
				// echo $message; die;

                  $to_email = $row_tkt['cust_id'];
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];
				  
				                        $created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'Intero Mail' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysqli_query($conn,$qrytransv) or die(mysqli_query($conn));
				

    $qry_updt_tkt="update support_tktdetails set assign_to='".$_POST['assign_to']."', status='Assigned', department='".$_POST['department']."', esc_lvl='".$_POST['esc_lvl']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($conn, $qry_updt_tkt);
$qry_updt_tkt="update stage_master_status set assign_to='".$_POST['assign_to']."' where cust_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($conn, $qry_updt_tkt);


    print "<script>window.location='/admin/support/edit_ticket.php?id=".$_POST['id']."'</script>";
}

$qry_department1="select department,esc_lvl,assign_to from support_tktdetails where tkt_id='".$_GET['id']."'";
$rs_department1=mysqli_query($conn, $qry_department1);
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
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));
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
  

    <div class="tab-pane animated fadeInRight" id="stage2">
                      <div class="user-profile-content">
                          <h5><strong>Stage</strong> 2</h5>
                          <div class="row">
                            <div class="col-md-6">
                        <div class="form-group">
                          <label>TICKET ID</label>
                              <input name="ticket_no" class="form-control js-example-diacritics" required>
                              </input>
                          </div>
                      </div>

















                       













                  </div>


                        
                    </div>
                  </div>








     
 
                    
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
                                  <option value="4">Stage-4</option>
                                  <option value="3">Stage-3</option>
                                  <option value="2">Stage-2</option>
                                  <option value="1">Stage-1</option>
                                </select>
                              </div>
                            <div class="form-group">
                              <label>Select User</label>
                              <!--<select class="form-control js-example-diacritics" name="assign_user">
                                <option value="">Select User</option>
                                <?php echo $user; ?>
                              </select>-->


                              <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
                              <!-- <select name="assign_to" id="assign_to" class="form-control js-example-diacritics" required> -->
                              <select name="assign_to"  class="form-control js-example-diacritics select2" required>
                                    <option value="">Select User</option>
                                    <?php echo $user; ?>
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

$rs_tkt_info1=mysqli_query($conn, $qry_tkt_info1);

while($row_tkt_info1=mysqli_fetch_array($rs_tkt_info1))    
{
  
    echo "<b>Assigned Date: </b>".$row_tkt_info1['date']."<br>";
    echo "<b>Assigned To: </b>".display_usernamebyuserid($row_tkt_info1['remark_adder'])."<br>";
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

                            
                          <h3><strong>Stage</strong>1 </h3>
                          <div class="table-responsive">
                            <table class="table table-hover table-striped">
                              <thead>
                                <tr>
                                  <th>Uploaded by</th>
                                  <th>Title</th>
                                  <th>Description</th>
                                  <th>File</th>
                                  <th>Date &amp; Time</th>
                                  <th>Action</th>
                                  
                              </thead>
							                       </tr>
                              <tbody>


                                <<tr>       <form method="POST" action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" enctype="multipart/form-data">
                        <td class="col-sm-2">
                <input type="text" name="title" class="form-control" placeholder="Title" value="<?php echo $_SESSION['user']; ?>" readonly  />
            </td>            
            <td class="col-sm-2">
              <select name="title" class="form-control">
                <option value="PAN">PAN</option>
                <option value="Share Certificate" >Share Certificate</option>
                <option value="Cancel Cheque">Cancel Cheque</option>
                <option value="CML">CML</option>
                <option value="ADHAAR">ADHAAR</option>
              </select>
            </td>
            <td class="col-sm-2">
                <input type="mail" name="description"  class="form-control" placeholder="Description" />
            </td>
            <td class="col-sm-2">
                <input type="file" name="fileToUpload"   class="form-control"/>
            </td>
             <td class="col-sm-2">
                <input type="text" value="<?php echo date('Y-m-d H:i:s'); ?>"  class="form-control" readonly/>
            </td>
                 
            </td>
            <td><button style="margin-left: 60px;" class="btn btn-primary" name="stage1" type="submit">Submit</button></td>
            </form>
        </tr>
                                
                                   
                              </thead></table>
<table class="table table-hover table-striped" style="width: 100%;">
                              
                                <?php 

$qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and status = '1'  ORDER BY  sno DESC ";   
   $rstr = mysqli_query($conn, $qry_name) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
          ?>
          <tr>
          <td><?php echo $rst['approved_by']; ?></td>
          <td><?php echo $rst['title']; ?></td>
          <td><?php  if ($rst['description']) {
            # code...
            echo $rst['description'];
          }else{
            echo "----------------";
          } ?></td>
          <td style="text-align: center;"><?php
           $file_name='/stage1/'.$rst['file'];
    echo "<a href='$file_name' target=_blank ><span class='fa fa-paperclip'></span>Attachment</a>"; ?></td>
          <td><?php echo $rst['created_at']; ?></td>
          </td>
                                    <td><form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST">
                                      <input type="hidden" name="stage_id" value="<?php echo $rst['sno'] ?>">
                                 <input class="btn btn-danger pull-right no-border-radius" style="display:inline-block;" value="Delete" name="del"  type="submit" >
                               </form></td>
          <td>

                                    <?php
                                    if ($rst['approved_status'] == 1 ) {
                                      ?>

                                      <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block; width:90px; " value="Approved" type="" >
                                      <?php 
                                      # code...
                                    }else{

                                     ?>
                                    

                                    <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST">
                                      <input type="hidden" name="stage_id" value="<?php echo $rst['sno'] ?>">
                                 <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Approve" name="stage2"  type="submit" >
                               </form>
                                    <?php } ?>
                                    
        </tr>
          <?php  
      }



                              
?>


</tr>



                              </tbody>
                            </table>
                            <h3>Add More</h3>
                            <table class="table order-list">
                       <tr>       <form method="POST" action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" enctype="multipart/form-data">
                                  
            <td class="col-sm-2">
                <input type="text" name="title" class="form-control" placeholder="Title"  />
            </td>
            <td class="col-sm-2">
                <input type="mail" name="description"  class="form-control" placeholder="Description" />
            </td>
            <td class="col-sm-2">
                <input type="file" name="fileToUpload"   class="form-control"/>
            </td>
            <td class="col-sm-2"><a class="deleteRow"></a>

            </td>
            <td><button class="btn btn-primary" name="stage1" type="submit">Submit</button></td>
            </form>
        </tr>
        <tr>
              </tr>
        
                            </table>
        
        
        
                
                        </div>
                     

                    <form method="POST" action="edit_ticket.php?id=<?php echo $_GET['id'] ?>">

                      <?php



      $sql_ticket = "select * from stage_master_status where cust_id = '".$_GET['id']."' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row_stage_get = mysqli_fetch_array($data);

  $get_status = $row_stage_get['stage1'];

                    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
                        $df =  json_decode($row_cat['text']);
                      ?>
                        
                        <label>Status</label>
                        <select name="stage_s" class="form-control">
<?php 
foreach($df as $re){
if ($re == $get_status) {
  # code...

?>
<option selected=""><?php echo $re;?></option>


<?php


}else{

  ?>
<option><?php echo $re;?></option>
  <?php 
}
?>



<?php } ?>
                        
                        </SELECT>
                        <input class="btn btn-primary" type="submit" name="stage_status" value="Submit">
                    </form>

 </div>
                    </div>    </div>

                  </div>
                </div> 
</div>
              </div>
        </section>
      </div>


<script>
 $(document).ready(function () {
    var counter = 0;

    $("#addrow").on("click", function () {
        console.log("okkk")
        var newRow = $("<tr> ");
        var cols = "";
        cols += ' <td><input type="text" class="form-control" name="title' + counter + '" placeholder="Title"/></td>';
        cols += '<td><input type="text" class="form-control" name="description' + counter + '" placeholder="Description"/></td>';
        cols += '<td><input type="file" class="form-control" name="file' + counter + '"/></td>';

        cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danget"   value="Delete"></td> ';
        cols += '<td><input type="button" name="stage1" class="btn btn-md btn-primary"  value="Submit"></td></form>';
        newRow.append(cols);
        $("table.order-list").append(newRow);
        counter++;
    });


    $("table.order-list").on("click", ".ibtnDel", function (event) {
        $(this).closest("tr").remove();       
        counter -= 1
    });


});



function calculateRow(row) {
    var price = +row.find('input[name^="price"]').val();

}

function calculateGrandTotal() {
    var grandTotal = 0;
    $("table.order-list").find('input[name^="price"]').each(function () {
        grandTotal += +$(this).val();
    });
    $("#grandtotal").text(grandTotal.toFixed(2));
}
</script>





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
$rs_tkt_info=mysqli_query($conn, $qry_tkt_info);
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
      

    if($row_tkt_info['file_name']!=''){
        $file_name='/support/uploads/'.$row_tkt_info['file_name'];
        echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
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


    <script type="importmap">
            {
                "imports": {
                    "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.2/ckeditor5.js",
                    "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.2/"
                }
            }
        </script>
        <script type="module">
            import {
                ClassicEditor,
                Essentials,
                Paragraph,
                Bold,
                Italic,
                Font,
				 List
            } from 'ckeditor5';

            ClassicEditor
                .create( document.querySelector( '#remark' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font,List ],
                    toolbar: [
						'undo', 'redo', '|', 'bold', 'italic', '|',
						'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor','|',
            'numberedList', 'bulletedList'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
        </script>
        <!-- A friendly reminder to run on a server, remove this during the integration. -->
        <script>
		        window.onload = function() {
		            if ( window.location.protocol === "file:" ) {
		                alert( "This sample requires an HTTP server. Please serve this file with a web server." );
		            }
		        };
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
    } else {
      $("#ticketHistoryPopup").slideDown("slow");
    }
  }

  
</script>


