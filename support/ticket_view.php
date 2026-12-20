<?php 
require_once('../config.php');

if(isset($_POST['submit']))
{
    
    //***file uploads code start

$target_dir = "uploads/";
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
$message .= '<pre style=font-size:15px;>'.$_POST['remark'].'</pre>';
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

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Ticket ID #<?php echo $row_tkt['tkt_id']; ?></b></h5>
</div>
<div class="modal-body">
 <h5 class="modal-title"><b>Subject: <?php echo $row_tkt['subject']; ?></b></h5>
        <!-- form code starts -->
	<!--
        <?php
        //if($row_tkt['status']!='Closed')
        //{
        ?>
        -->	<div class="panel-body">
                   
                    <form role="form" method="post" action="ticket_view.php" enctype="multipart/form-data">
			
                        <div class="row">
			    <div class="form-group col-xs-12">
				<label>Reply</label>
                                <input type="hidden" name="id" value="<?php echo $row_tkt['tkt_id'] ?>">
                                <textarea name="remark" class="form-control input-sm" placeholder="Reply" required style="height:40px;"></textarea>
			    </div>
			</div>
                        <div class="row">
			    <!--
                            <div class="form-group col-xs-5">
				<label>Ticket Status</label>
                                <select name="status" class="form-control input-sm" required>
                                    <option value="">Select Status</option>
                                    <option>In-Progress</option>
                                    <option>Closed</option>
                                </select>
			    </div>
                            -->
                            <style>
                            option#lev_sel{background-color:grey !important;color:white;}
                            </style>
                            <div class="form-group col-xs-4">
                <label>Ticket Priority Level</label>
                                <select name="level" class="form-control input-sm" required>
                                    <option id="lev_sel"><?php echo $row_tkt['level']; ?><br /></option>
                                    <option>Critical</option>
                                    <option>High</option>
                                    <option>Medium</option>
                                    <option>Low</option>
                                    <option>Very Low</option>
                                </select>
                </div>
                            
                            <div class="form-group col-xs-4">
                                <label> Attach File (If Any):</label>
				<input type="file" name="fileToUpload" id="fileToUpload" class="form-control input-sm">
                            </div>
			
                        
                        <div class="form-group col-xs-4">
                                <br>
			    	<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                            </div>
			</div>
                        
                    </form>
		</div>
	<!--
        <?php
        //}
        //else {
        //    echo '<br />';
        //}
        ?>
        -->
	<!--form code ends-->
<?php       
$qry_tkt_info="select * from support_tkt_trans where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' order by sno DESC";
$rs_tkt_info=$conn->query($qry_tkt_info);
while($row_tkt_info=$rs_tkt_info->fetch_array())    
{
    echo "<b>".$row_tkt_info['remark_adder']." - ".$row_tkt_info['date']."</b><br>";
    echo "<b>Priority: ".$row_tkt_info['level'].", Status: ".$row_tkt_info['status']."</b>";
    if($row_tkt_info['file_name']!='')
    {
        $file_name='uploads/'.$row_tkt_info['file_name'];
    echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
}
    echo "<br><pre>".$row_tkt_info['remark']."</pre>";
}
?>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>




