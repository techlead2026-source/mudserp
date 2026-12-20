<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin Edit  Ticket page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
       
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>
  <?php
function get_user_name($id,$conn)
{
    $name='';
    $qry_name="select * from user where sno='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    echo $name;
}
function get_user_name_1($id,$conn)
{
    $name='';
    $qry_name="select * from user where userid='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    echo $name;
}
  $id = $_GET['id'];

  $sql_ticket = "select * from support_tktdetails where tkt_id = '$id' ";

  $data = mysqli_query($conn, $sql_ticket);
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

  $qry_name = "select name, userid from customer where email='".$row['cust_id']."'";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
  
  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];
//  $service  = $row_name['service '];

  ?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
            <!--<li><a href="index.php">Support Desk</a></li>-->
            <!--<li><a href="list_ticket.php?p=1">Manage Ticket</a></li>-->
            <li class="active">Ticket Detail</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Ticket Detail</h1>
        </section>
<form method="post" action="edit_ticket.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />

        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-4">
                <div class="box-info">
                  <h4> Ticket ID: <?php echo $tkt_id; ?></h4>
                  <h5>by <strong>Company Name:</strong> <?php echo $customer_name; ?></h5>
                  <h6><strong>Contact Person:</strong> <?php echo $contact_person; ?></strong></h6>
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
          </form>
                <div class="box-info">
                  <h2>Update Ticket Status</h2>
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
                        <option value="Resolved">Resolved</option>
                        <option value="Closed">Closed</option>
                      </select>
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
                      
                    </form>
                </div>
  <div class="box-info">
    <h2>Update Ticket Priority</h2>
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


              <div class="col-md-8">
                <div class="box-info full">
                  <ul class="nav nav-tabs nav-justified">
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
    echo "<script>alert('Sorry, your file is too large.'); history.back();</script>";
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
    $rs_tkt=mysqli_query($conn, $qry_tkt) or die(mysqli_error($conn));
    $row_tkt=mysqli_fetch_array($rs_tkt);

    $tkt_id = $row_tkt['tkt_id'];
    
    $qry_name="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
    $row_name=mysqli_fetch_array($rs_name);
    
    $qry_updt_tkt="update support_tktdetails set status='Customer Pending', level='".$_POST['level']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($conn, $qry_updt_tkt);
    
    if($row_tkt['assign_to']=='Not Assigned')
    {
    $qry_updt_tkt="update support_tktdetails set assign_to='".$_SESSION['user_id']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=mysqli_query($conn, $qry_updt_tkt);
    }
    
    $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,status,level,remark,remark_adder,company_id) values('".$_POST['id']."','".$row_tkt['cust_id']."','".$row_tkt['department']."','Customer Pending','".$_POST['level']."','".$_POST['remark']."','".$row_name['name']."','".$_SESSION['company_id']."')";
    $exe_qry_tkt=mysqli_query($conn, $qry_tkt_trans);
    
    
    $qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$row_tkt['cust_id']."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
    
     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
        $qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
$exe_update=$conn->query($qry_update);
             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }
    
    
     /*
     * Email code
     */
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
$row_info = mysqli_fetch_assoc($rs_info);
    
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1)
{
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
//    $rs_name1=mysqli_query($conn, $qry_name1) or die(mysqli_error($conn));
//    $row_name1=mysqli_fetch_array($rs_name1);
                
//    $to=$row_tkt['cust_id'].$email1;
    $to=$row_tkt['cust_id'];
//echo $to;

$subject = "Ticket Id-".$_POST['id']." # ".$row_tkt['subject'];
//echo $subject;
$message = '';
$message .= '<pre style=font-size:15px;>'.$_POST['remark'].'</pre>';
$message .= 'Priority: ' .$_POST['level'].'<br>';
$message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br><br>';
$message .= 'Regards<br>';
$message .= 'SERVICE ADMIN <br>'.$row_name['name'];
$message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: '.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
$from = $row_info['reply_to'];
//echo $from;
//echo $message;
   //$headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
   //$headers .= "CC: ".$email."\r\n";
   //echo $email;
    //$headers .= "Content-type: text/html\r\n";
    //mail($to,$subject,$message,$headers);
     $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 
    send_mail($message3,$subject,$to,$from,$row_info['emailer_name']); 
}
}
    print "<script>window.location='/admin/support/edit_ticket.php?id=".$tkt_id."'</script>";
}
}

$qry_tkt="select * from support_tktdetails where tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
$rs_tkt=mysqli_query($conn, $qry_tkt) or die(mysqli_error($conn));
$row_tkt=mysqli_fetch_array($rs_tkt);

$tkt_id = $row_tkt['tkt_id'];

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
                        <h5><strong>Ticket</strong> Description</h5>
                        <!--<p><b>Ticket ID: <?php echo $row_tkt['tkt_id']; ?></b></p>-->
                        
                        <p><b>Subject: <?php echo $row_tkt['subject']; ?></b></p>
                        <!--<div class="summernote"></div
                   <input type="hidden" name="id" value="<?php echo $row_tkt['tkt_id'] ?>">-->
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

                   <label>Message Reply</label>
                     
                      <textarea name="remark" class="form-control" placeholder="Enter Message" rows="7"></textarea>

                        <div class="form-group relative">
                        <label> Attach File (If Any):</label>

                        <input type="file" name="fileToUpload" id="fileToUpload">
                        </div>
                        <div class="form-group fl-wd" >
                        <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit" name="submit">
                        </div>
						<br>
              </form>
            <?php
        }
        else {
            echo '<br />';
        }
        ?>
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
    echo "<pre>".$row_tkt_info['remark']."</pre><hr>";
   
}
?>
<!--end code for tab 1-->



                        <hr>
        
</div>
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
   

    $qry_updt_tkt="update support_tktdetails set assign_to='".$_POST['assign_to']."', status='Assigned', department='".$_POST['department']."', esc_lvl='".$_POST['esc_lvl']."' where tkt_id='".$_POST['id']."'";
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
                                 <option value="">Select Department</option>
                                  <?php echo $department; ?>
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

$rs_tkt_info1=mysqli_query($conn, $qry_tkt_info1);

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
$rs_tkt=mysql_query($qry_tkt) or die(mysql_error($db));
$row_tkt=mysql_fetch_array($rs_tkt);


								 
$qry_tkt_info="select * from support_tkt_trans where tkt_id='".$_GET['id']."' and file_name<>'' and company_id='".$_SESSION['company_id']."' order by sno DESC";
$rs_tkt_info=mysql_query($qry_tkt_info);
while($row_tkt_info=mysql_fetch_array($rs_tkt_info))    
{
    echo "<tr><td>".$row_tkt_info['remark_adder']."</td><td>".$row_tkt['subject']."</td><td>".$row_tkt_info['remark']."</td>";
    echo "<b>Priority: ".$row_tkt_info['level'].", Status: ".$row_tkt_info['status']."</b>";
    if($row_tkt_info['file_name']!='')
    {
        $file_name='/support/uploads/'.$row_tkt_info['file_name'];
    echo "<td><a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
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
        </section>
      
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>

</div>
<?php
}

	 ?>