<style>
h4{
	margin-top: 0px !important;
    margin-bottom: 20px !important;
} 
.content-wrapper{
	position:relative;
}
.navbar-custom-menu1.menu-landscape{
	display:none;
} 
#sidebar_width{
	display:none !important; 
}
.log-file{
	margin-top:80px; 
	background:white; 
	font-family: 'LatoRegular';
	height:auto !important;
	margin-bottom:20px;
}
.pree{
	border: none !important;
	margin:0px; 
	background:white !important; 
	font-family: 'LatoRegular' !important;
	margin-bottom:20px;
	padding:10px;
}
::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}

::-webkit-scrollbar-track {
  background: transparent;
}

::-webkit-scrollbar-thumb {
  background: #888;
 /* border-radius: 10px;*/
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
<?php 

include_once('chklogin.php');
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
		
		
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Ticket History Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

/*			ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$qry_customer="SELECT customer.name
FROM customer
JOIN support_tktdetails
ON support_tktdetails.cust_id = customer.email
WHERE support_tktdetails.sno = ".$_GET['id']; 
$rs_customer = mysqli_query($db, $qry_customer); mysqli_error($db);
$row_customer = mysqli_fetch_array($rs_customer);*/

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
	    //visited($_SERVER['REMOTE_ADDR'], 'Visited:MIS Report Management/Help Desk Report/Ticket Detail History Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
		visited(
    $_SERVER['REMOTE_ADDR'],
    'Visited:MIS Report Management/Help Desk Report/Viewed Ticket History | Ticket ID: '.$_GET['id'],
    $_SERVER['REQUEST_URI'],
    $_SERVER['HTTP_REFERER']
);



$ids=$_GET['id'];
 $qry_tkt_infos="select * from support_tkt_trans where tkt_id='$ids' and company_id='".$_SESSION['company_id']."' order by sno DESC"; 
$rs_tkt_infos=mysqli_query($db, $qry_tkt_infos);
$customer_id= mysqli_fetch_assoc($rs_tkt_infos);
$cust_id= $customer_id['cust_id'];

$com_name="select * from customer  where (email='$cust_id' or authority_email = '$cust_id') and company_id = '".$_SESSION['company_id']."'";
		$com_deta=mysqli_query($db,$com_name);
		$company_get=mysqli_fetch_array($com_deta);
		$company_name=$company_get['name'];     


$getqry= "select customer_feedback,add_by from support_tktdetails where tkt_id='$ids'";
$rowqry= mysqli_query($db,$getqry);
$rows= mysqli_fetch_array($rowqry);

// $qry_name12 = "select name from user where sno='".$rows['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	// $rs_name12 = mysqli_query($conn, $qry_name12);
	// $row_name12 = mysqli_fetch_array($rs_name12);  


   // $qry_name123 = "select name from customer where sno='".$rows['add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  // $rs_name123 = mysqli_query($conn, $qry_name123);
  // $row_name123 = mysqli_fetch_array($rs_name123);	

?>
 <div style="min-height: 903px;" class="content-wrapper">
      
		
		<section class="wrap_logs">
          <div class="container-fluid" style="padding-left:0px;padding-rght:0px; margin-left:-20px !important;">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="log-file" style="">
				
				
                    <div class="" style="margin:10px; font-size:20px"><span> Ticket Id:-  <?php echo $_GET['id']; ?></span><br>Company Name:-<?php echo $company_name?>
					<!--<span>Comapny Name :- <?php echo $row_customer['name'] ?? '' ?></span>-->
					</div>
					
					<?php 
					if($rows['customer_feedback']!=''){
					?>
					<button class="btn btn-primary" id="toggleFeedbackBtn" style="margin-top:10px;margin-left:10px">Show Customer Feedback</button>
				<div class="" id="customerFeedback" style="margin-top:10px; margin-left:10px;display:none"><?php echo $rows['customer_feedback'];?> </div>
					<?php } ?>
					
                    <div class="pree"> 

 <?php
              $qry_tkt_info11="select * from support_tktdetails where tkt_id='".$_GET['id']."' and status='Closed' and company_id='".$_SESSION['company_id']."'";
$rs_tkt_info11=mysqli_query($conn, $qry_tkt_info11);  

$data= mysqli_fetch_array($rs_tkt_info11);
$user_name= display_usernamebyuserid($data['closed_user_id']);
$closed_date = formatDateByCompany($data['closed_date']);
		$hasTime = (date('H:i:s', strtotime($data['closed_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $closed_date)) {
    $closed_date .= ' ' . date('H:i:s', strtotime($data['closed_date']));
}
$status= $data['status'];
if($user_name!=''){
	
?>               
<h4><b><?=$user_name?></b> Closed this ticket at <?=$closed_date;?>, status - <b><?=$status;?></b></h4>

<?php
}   
?>					
				 
				  <?php
				  
		$id=$_GET['id'];   
 $qry_tkt_info="select * from support_tkt_trans where tkt_id='$id' and company_id='".$_SESSION['company_id']."' order by sno DESC"; 
$rs_tkt_info=mysqli_query($db, $qry_tkt_info);
while($row_tkt_info=mysqli_fetch_array($rs_tkt_info)) { 
$qry_name12 = "select name,display_username from user where sno='".$row_tkt_info['ticket_add_by']."' AND company_id = '".$_SESSION['company_id']."'";
	$rs_name12 = mysqli_query($conn, $qry_name12);
	$row_name12 = mysqli_fetch_array($rs_name12);  


   $qry_name123 = "select name from customer where sno='".$row_tkt_info['ticket_add_by']."' AND company_id = '".$_SESSION['company_id']."'";
  $rs_name123 = mysqli_query($conn, $qry_name123);
  $row_name123 = mysqli_fetch_array($rs_name123);
  ?>
  <h4><b>
  <?php if($row_name12['display_username']!=''){
		echo $row_name12['display_username'];
	}
	elseif($row_name123['name']!=''){
		echo $row_name123['name'];  
	}
	else{
		//echo '--'; 
		echo '';     
	} ?> (<?php $dept_display = display_department_name($row_tkt_info['department']); echo $dept_display != '' ? $dept_display : $company_name; ?>)</b> Says at <?=formatDateByCompany($row_tkt_info['date']);?>, status - <b><?=$row_tkt_info['status'];?></b>, with <?=display_priority_name($row_tkt_info['level']);?> Priority.</h4>
  
  <?php
  
     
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
	
    
     // if ($row_tkt_info['file_name'][0] == "h"){
       // echo "<td><a href='".$row_tkt_info['file_name']."' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a></td>";
     // } else{

    // if($row_tkt_info['file_name']!=''){
        // $file_name='/support/uploads/'.$row_tkt_info['file_name'];
        // echo "<a href='$file_name' target=_blank style='float:right;'><span class='fa fa-paperclip'></span>Attachment</a>";
    // }
  // }
    echo "<div>".$row_tkt_info['remark']."</div><hr>";
   
} ?></div>
                </div>
              </div>
            </div>
          </div> 
          </div>
        </section>
		</div>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		
		<script>
    $(document).ready(function() {
        $('#toggleFeedbackBtn').click(function() {
            $('#customerFeedback').slideToggle();

            
        });
    });
</script>
		
		 <?php include_once("footer.php");

?>



