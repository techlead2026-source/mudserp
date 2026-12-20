<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

       
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
   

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

  ?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="list_ticket.php">View Ticket</a></li>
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
                  <h5>How to install your application?</h5>
                  <h5>by <strong>Company Name:</strong> <?php echo $customer_name; ?></h5>
                  <h6><strong>Contach Person:</strong> <?php echo $contact_person; ?></strong></h6>
                  <ul class="list-group">
                    <li class="list-group-item">
                    <span class="badge badge-success"><?php echo $date; ?></span>
                    Generated On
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
                        <option><?php echo $status; ?></option>
                        <option value="Reopen">Reopen</option>
                        <option value="Closed">Closed</option>
                      </select>
                        <div class="help-box">Note: Client can itself close the ticket.</div>
                        </div>
                      </div>
                      
                    </form>
                </div>
                
  <div class="box-info">
    <h2><strong>Update Ticket</strong> Priority</h2>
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
                        
                        </div>
                      </div>
                      
        </form>
                </div>
              </div>


              <div class="col-md-8">
                <div class="box-info full">
                  <ul class="nav nav-tabs nav-justified">
                    <li class="active"><a href="#detail" data-toggle="tab"><i class="fa fa-arrows"></i> Detail</a></li>
                    <li><a href="#attachment" data-toggle="tab"><i class="fa fa-paperclip"></i> Attachment</a></li>
                  </ul>
                  <div class="tab-content">
<!--start code tab1-->
<?php


if (isset($_POST['stage1'])) {


    $target_dir = "../../stage1/";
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

     // print_r($file_name);
     // die;

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
        $qry_update="update ros_stage1 set file='".$file_name."' where sno='".$tkt_tid."' and company_id='".$_SESSION['company_id']."'";
        $exe_update=$conn->query($qry_update);

   
             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }


  }

}



if(isset($_POST['submit']))
{
    die;
    //***file uploads code start

$target_dir = "../uploads/";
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
    
    
    $qry_tkt="select * from support_tktdetails where tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_tkt=mysql_query($qry_tkt) or die(mysql_error($db));
    $row_tkt=mysql_fetch_array($rs_tkt);
    
    $qry_name="select name,userid from customer where email='".$row_tkt['cust_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_name=mysql_query($qry_name) or die(mysql_error($db));
    $row_name=mysql_fetch_array($rs_name);
    
    if($row_tkt['status']=='Closed')
    {
    $status='Reopen';    
    }
 else {
    $status='Customer Reply';    
    }
    $qry_updt_tkt="update support_tktdetails set status='".$status."', level='".$_POST['level']."' where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=$conn->query($qry_updt_tkt);
    
    $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,status,level,remark,remark_adder,company_id) values('".$_POST['id']."','".$row_tkt['cust_id']."','".$status."','".$_POST['level']."','".$_POST['remark']."','".$row_name['userid']."','".$_SESSION['company_id']."')";
    $exe_qry_tkt=$conn->query($qry_tkt_trans);
    
    
    $qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$row_tkt['cust_id']."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
    
     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
        $qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
$exe_update=$conn->query($qry_update);
echo "<script>alert('Your Document Uploaded Successfully .'); </script>";
             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }
    
    
    
    /*
     * Email code
     */
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
$row_info = mysql_fetch_assoc($rs_info);
    
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1)
{
    $qry_email="select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                $rs_email=$conn->query($qry_email);
                $row_email=$rs_email->fetch_assoc();
                $email=$row_email['email'];
    
    $qry_email1="select email from user where level='user' and userid='".$row_tkt['assign_to']."' and company_id='".$_SESSION['company_id']."'";
                $rs_email1=$conn->query($qry_email1);
                $email1='';
                while($row_email1=$rs_email1->fetch_assoc())
                {
                $email1 .=','.$row_email1['email'];
                }
    
    $to=$_SESSION['user_id'].$email1;
//echo $to;

$subject = "Ticket Id-".$_POST['id']." # ".$row_tkt['subject'];
//echo $subject;
$message = '';
$message .= '<span style=font-size:15px;>'.$_POST['remark'].'</span>';
$message .= 'Priority: ' .$_POST['level'].'<br>';
$message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br><br>';
$message .= 'Regards<br>';
$message .= $row_name['name'];
$message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
$from = $_SESSION['user_id'];
//echo $message;
   $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
   $headers .= "CC: ".$email."\r\n";
    $headers .= "Content-type: text/html\r\n";
mail($to,$subject,$message,$headers);
}   
}   
    
    print "<script>window.location='ticket_list.php?p=1'</script>";
    
}
}

$qry_tkt="select * from support_tktdetails where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_tkt=mysql_query($qry_tkt) or die(mysql_error($db));
$row_tkt=mysql_fetch_array($rs_tkt);



   
?>


                    <!--tab no 1-->
<div id="detail" class="tab-pane animated fadeInRight active">
<?php
        if($row['status']!='Closed')
        {
        ?>
            <form role="form3" method="post" action="edit_ticket.php" enctype="multipart/form-data" name="details">
          
            <input type="hidden" name="id" value="<?php echo $row['tkt_id'] ?>">
                      <div class="user-profile-content">
                        <h5><strong>Ticket</strong> Description</h5>
                        <!--<p><b>Ticket ID: <?php echo $row['tkt_id']; ?></b></p>-->
                        
                        <p><b>Subject: <?php echo $row_tkt['subject']; ?></b></p>
                        <!--<div class="summernote"></div
                   <input type="hidden" name="id" value="<?php echo $row['tkt_id'] ?>">-->
              <div class="form-group">
                <label>Ticket Priority Level</label>
                    <select name="level" class="form-control js-example-diacritics" required>
                        <option id="lev_sel"><?php echo $row['level']; ?><br /></option>
                        <option>Critical</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                        <option>Very Low</option>
                    </select>
                </div>

                   <label>Message Reply</label>
                     
                      <textarea name="remark" id="remark" class="form-control" placeholder="Enter Message" rows="7"></textarea>

                        <div class="form-group relative">
                        <label> Attach File (If Any):</label>

                        <input type="file" name="fileToUpload" id="fileToUpload">
                        </div>
                        <div class="form-group fl-wd">
                          
                        <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Save" type="submit" name="submit">
                        </div>
              </form>
              </div>
            <?php
        }
        else {
            echo '<br />';
        }
        ?>
        <hr>
                        <h2>
                          <strong>Ticket</strong>
                          History
                        </h2>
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
        $file_name='../uploads/'.$row_tkt_info['file_name'];
    echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
}
    echo "<b>Message:</b>";
    echo "<div>".$row_tkt_info['remark']."</div><hr>";
}
?>
<hr>
   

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
                                  <th>Status</th>
                                  <th>Date &amp; Time</th>
                                  <th>Chosee File</th>
                                  
                              </thead>
							  </tr>
                              <tbody>

                                <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST" enctype="multipart/form-data" name="details">
                                  <?php

                                         $qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and title = 'PAN'  ORDER BY  sno DESC ";
                                      $rs_name1=mysql_query($qry_name) or die(mysql_error($db));
                                      $stage_data_pan=mysql_fetch_array($rs_name1);

                                   ?>

                                <tr>
                                  <input type="hidden" name="cust_id" value="<?php echo $customer_name; ?>" readonly="">
                                  <input type="hidden" name="title" value="PAN" readonly="">
                                  <td><?php echo $stage_data_pan['approved_by']; ?></td>
                                  <td>PAN </td>
                                  <td><input type="text" name="description" value="<?php echo $stage_data_pan['description']; ?>"></td>
                                  <td><?php if ($stage_data_pan['status'] == 1 ) {
                                    # code...
                                    echo "Uploaded";
                                  }else{
                                    echo "Pending";
                                  }

                                   ?> </td>
                                  <td><?php echo $stage_data_pan['created_at']; ?></td>
                                  <td><input style="width: 145px;" type="file" required="" name="fileToUpload" id="fileToUpload">
                                          </td>
                                  <td>
                                      <?php
                                    if ($stage_data_pan['approved_status'] == 1 ) {
                                      ?>

                                      <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block;" value="Approved" readonly type="button" >
                                      <?php 
                                      # code...
                                    }else{

                                     ?>
                                    


                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Upload" type="submit" name="stage1" >

                            <?php } ?>


                                    </td>
                                </tr>     

                              </form>

                                


                                  <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST" enctype="multipart/form-data" name="details">
                                  
                                  <?php

                                         $qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and title = 'ADHAAR '  ORDER BY  sno DESC ";
                                          $rs_name1=mysql_query($qry_name) or die(mysql_error($db));
                                          $stage_data_pan=mysql_fetch_array($rs_name1);

                                   ?>

                                <tr>
                                  <input type="hidden" name="cust_id" value="<?php echo $customer_name; ?>" readonly="">
                                  <input type="hidden" name="title" value="ADHAAR " readonly="">
                                  <td><?php echo $stage_data_pan['approved_by'];; ?></td>
                                  <td>ADHAAR  </td>
                                  <td><input type="text" name="description" value="<?php echo $stage_data_pan['description']; ?>"></td>
                                  <td><?php if ($stage_data_pan['status'] == 1 ) {
                                    # code...
                                    echo "Uploaded";
                                  }else{
                                    echo "Pending";
                                  }

                                   ?> </td>
                                  <td><?php echo $stage_data_pan['created_at']; ?></td>
                                  <td><input type="file" required="" style="width: 145px;" name="fileToUpload" id="fileToUpload">
</td>
                                <td>
                                      <?php
                                    if ($stage_data_pan['approved_status'] == 1 ) {
                                      ?>

                                       <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block;" value="Approved" readonly type="button" >
                                      <?php 
                                      # code...
                                    }else{

                                     ?>
                                    


                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Upload" type="submit" name="stage1">

                            <?php } ?>


                                    </td>
                                </tr>     

                              </form>




  <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST" enctype="multipart/form-data" name="details">
                                  
                                  <?php

                                         $qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and title = 'Share Certificate'  ORDER BY  sno DESC ";
    $rs_name1=mysql_query($qry_name) or die(mysql_error($db));
    $stage_data_pan=mysql_fetch_array($rs_name1);

                                   ?>

                                <tr>
                                  <input type="hidden" name="cust_id" value="<?php echo $customer_name; ?>" readonly="">
                                  <input type="hidden" name="title" value="Share Certificate" readonly="">
                                  <td><?php echo $stage_data_pan['approved_by']; ?></td>
                                  <td>Share Certificate </td>
                                  <td><input type="text" name="description" value="<?php echo $stage_data_pan['description']; ?>"></td>
                                  <td><?php if ($stage_data_pan['status'] == 1 ) {
                                    # code...
                                    echo "Uploaded";
                                  }else{
                                    echo "Pending";
                                  }

                                   ?> </td>
                                  <td><?php echo $stage_data_pan['created_at']; ?></td>
                                  <td><input type="file" required="" style="width: 145px;" name="fileToUpload" id="fileToUpload">
</td>
                                <td>
                                      <?php
                                    if ($stage_data_pan['approved_status'] == 1 ) {
                                      ?>

                                       <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block;" value="Approved" readonly type="button" >
                                      <?php 
                                      # code...
                                    }else{

                                     ?>
                                    


                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Upload" type="submit" name="stage1">

                            <?php } ?>


                                    </td>
                                </tr>     

                              </form>




  <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST" enctype="multipart/form-data" name="details">
                                  
                                  <?php

                                         $qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and title = 'Cancel Cheque'  ORDER BY  sno DESC ";
    $rs_name1=mysql_query($qry_name) or die(mysql_error($db));
    $stage_data_pan=mysql_fetch_array($rs_name1);

                                   ?>

                                <tr>
                                  <input type="hidden" name="cust_id" value="<?php echo $customer_name; ?>" readonly="">
                                  <input type="hidden" name="title" value="Cancel Cheque" readonly="">
                                  <td><?php echo $stage_data_pan['approved_by']; ?></td>
                                  <td>Cancel Cheque </td>
                                  <td><input type="text" name="description" value="<?php echo $stage_data_pan['description']; ?>"></td>
                                  <td><?php if ($stage_data_pan['status'] == 1 ) {
                                    # code...
                                    echo "Uploaded";
                                  }else{
                                    echo "Pending";
                                  }

                                   ?> </td>
                                  <td><?php echo $stage_data_pan['created_at']; ?></td>
                                  <td><input type="file" required="" style="width: 145px;" name="fileToUpload" id="fileToUpload">
</td>
                                <td>
                                      <?php
                                    if ($stage_data_pan['approved_status'] == 1 ) {
                                      ?>

                                       <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block;" value="Approved" readonly type="button" >
                                      <?php 
                                      # code...
                                    }else{

                                     ?>
                                    


                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Upload" type="submit" name="stage1">

                            <?php } ?>


                                    </td>
                                </tr>     

                              </form>




                              <form action="edit_ticket.php?id=<?php echo $_GET['id']; ?>" method="POST" enctype="multipart/form-data" name="details">
                                  
                                  <?php

                                         $qry_name="select * from ros_stage1 where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' and title = 'CML'  ORDER BY  sno DESC ";
    $rs_name1=mysql_query($qry_name) or die(mysql_error($db));
    $stage_data_pan=mysql_fetch_array($rs_name1);

                                   ?>

                                <tr>
                                  <input type="hidden" name="cust_id" value="<?php echo $customer_name; ?>" readonly="">
                                  <input type="hidden" name="title" value="CML" readonly="">
                                  <td><?php echo $stage_data_pan['approved_by']; ?></td>
                                  <td>CML</td>
                                  <td><input type="text" name="description" value="<?php echo $stage_data_pan['description']; ?>"></td>
                                  <td><?php if ($stage_data_pan['status'] == 1 ) {
                                    # code...
                                    echo "Uploaded";
                                  }else{
                                    echo "Pending";
                                  }

                                   ?> </td>
                                  <td><?php echo $stage_data_pan['created_at']; ?></td>
                                  <td><input type="file" required="" style="width: 145px;" name="fileToUpload" id="fileToUpload">
</td>
                                <td>
                                      <?php
                                    if ($stage_data_pan['approved_status'] == 1 ) {
                                      ?>

                                      <input class="btn btn-warning pull-right no-border-radius" style="display:inline-block;" readonly="" value="Approved" type="submit" name="stage1">
                                      <?php 
                                      # code...
                                    }else{

                                     ?>

                              <input class="btn btn-primary pull-right no-border-radius" style="display:inline-block;" value="Upload" type="submit" name="stage1">

                            <?php } ?>


                                    </td>
                                </tr>     

                              </form>









                                 
                                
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
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 

<?php
}

	 ?>
<script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('remark', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>