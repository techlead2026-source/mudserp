<!DOCTYPE html>
<?php
include_once('chklogin.php');

  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }
         
      $qrycat = "select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysqli_query($conn, $qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = mysqli_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
    
      $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysqli_query($conn, $qryacc_n) or die (mysqli_error($conn));

      $acc_n='';
      while($rowacc_n = mysqli_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }
   
      $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysqli_query($conn, $qryacc_t) or die (mysqli_error($conn));

      $acc_t='';
      while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
      }
    
   
      $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
   
      $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
      $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

      $assign_to_cust="";
      $assgn="select name, userid from user where company='".$_SESSION['company']."' order by name";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.$assgn2['name'].'</option>';
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn2['status'].'">'.$assgn2['status'].'</option>';
      }
    
      $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $bank='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<script>
function showUser(str) {
  str = encodeURIComponent(str);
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
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="height: auto;" class="content-wrapper">
        <section class="navbar-custom-menu menu-landscape col-md-12">
          <ul class="nav navbar-nav">
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Open New Ticket</a></li>
            <li class="active"><a href="#">Manage Tickets</a></li>
            <li><a href="#">Rapid Chat Action</a></li>
            <li><a href="#">Add New AMC</a></li>
            <li><a href="#">Manage AMC</a></li>
            <li><a href="#">View Services</a></li>
            <li><a href="#">View SLA</a></li>
            <li><a href="#">Analytical Reports</a></li>
          </ul>
          
        </section>
        
        <section class="content-header col-md-12">
          
          
    
           
           
          
        </section>

        <!----- Pagination ---->
        <div class="col-md-12 pagination_new">
          <div class="col-md-4 ">
            <div class="col-md-3">
              <a href="#"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
                                      <i class="fa fa-step-backward" aria-hidden="true"></i>
                                    
            </div>
            <div class="col-md-6 text-center">
              Page 1 of 3 (Total Tickets: 88)
            </div>
            <div class="col-md-3 text-right">
              <a href="#"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
              &nbsp;&nbsp;&nbsp;&nbsp;
              <a href="#"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-8 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#">Add New Task</a></li>
            <li><a href="#">Download Task</a></li>
          </ul>
          </div>
        </div>
        <!--- Pagination #END --->


        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="list_ticket.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="hidden" name="p" value="1">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="search" class="form-control" placeholder="Keywords">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics">
                    <option value="">Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              
              <!---
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>

              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="form-control js-example-diacritics">
                    <option value="">Select Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>

                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              -->

              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1"> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2"> Keywords</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3"> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4"> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5"> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6"> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7"> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="8"> End Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="9"> Record Per Page</label></li>
                    </ul>
                    </div>
                  </div>
                </div>
              </div>

            </form>

          </section>
        </div>

        <?php
                                        if(isset($_POST['upload']))
                                        {
                                          $fname = $_FILES['file']['name'];
                                          echo 'Upload File Name is: ' .$fname. ' ';
                                          $chk_ext = explode(".", $fname);

                                          if (strtolower(end($chk_ext)) == "csv")
                                          {
                                            $file = $_FILES['file']['tmp_name'];
                                            //echo $file;
                                            $handle = fopen($file, "r");
                                            $check=1;
                                            while(($fileop = fgetcsv($handle, 1000, ","))!== false)
                                            {
                                           
                                            $subject = $fileop[0];
                                            //$cust_id = $fileop[1];
                                            $customer_name = $fileop[1];
                                            $department = $fileop[2];
                                            $category = $fileop[3];
                                            $service = $fileop[4];
                                            $level = $fileop[5];
                                            $description = $fileop[6];

                                            /*$esc_lvl = $fileop[7];
                                            $assign_to = $fileop[8];
                                            
                                            $status = $fileop[9];
                                            $date = $fileop[10];
                                            $company_id = $fileop[11];*/

                                            //$date = $fileop[7];
                                            //$date=date('Y-m-d',strtotime($date));
                                            
                                            if($check!=1)
                                            {
                                              $today = date("Y-m-d H:i:s");

                                              $qry_name = "select userid,email from customer where name='".$customer_name."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name = mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name = mysqli_fetch_array($rs_name);

                                              $cust_name = $row_name['userid'];
                                              $cust_id = $row_name['email'];
                                              

                                              /*$qry_name="select name,userid from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                                              $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
                                              $row_name=mysqli_fetch_array($rs_name);*/
                                                        
                                              $qry_tkt = "insert into support_tktdetails (cust_id, subject, department, esc_lvl, assign_to, category, service, level, status, description, date, company_id) values ('".$cust_id."','$subject', '$department', 1,'Not Assigned', '$category','$service', '$level', 'Open', '$description', '$today', '".$_SESSION['company_id']."')";

                                              $exe_tkt=$conn->query($qry_tkt);
                                              


                                              $qry_tkt_id = "select max(tkt_id) as id from support_tktdetails where cust_id='".$cust_id."' and company_id='".$_SESSION['company_id']."'";
                                                        $rs_tkt_id=$conn->query($qry_tkt_id);
                                                        $row_tkt_id=$rs_tkt_id->fetch_assoc();
                                                        $tkt_id=$row_tkt_id['id'];
                                                        
                                              $qry_tkt_trans = "insert into support_tkt_trans (tkt_id, cust_id, department, esc_lvl, status, level, remark, remark_adder, company_id) values('$tkt_id','".$cust_id."', '$department', 1, 'Open', '$level', '$description', '".$row_name['userid']."','".$_SESSION['company_id']."')";
                                                $exe_qry_tkt = mysqli_query($conn, $qry_tkt_trans);

                                    //code for mail
                                    $qry_info = "select * from user_support where company_id='".$_SESSION['company_id']."'";
                                    $rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
                                    $row_info = mysqli_fetch_assoc($rs_info);

                                    if($row_info['email_alert_sup']==1)
                                    {
                                      if($row_info['email_alert_user']==1)
                                    {       
                                        $qry_email = "select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email = $conn->query($qry_email);
                                        $row_email = $rs_email->fetch_assoc();
                                        $email = $row_email['email'];
                                              
                                        $qry_email1 = "select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
                                        $rs_email1 = $conn->query($qry_email1);
                                        $email1 ='';
                                        while($row_email1=$rs_email1->fetch_assoc())
                                        {
                                        $email1 .=','.$row_email1['email'];
                                        }
                                        $to = $_POST['cust_id'].$email1;
                                        //echo $to;

                                        $subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
                                        //echo $subject;
                                        $message = '';
                                        $message .= '<pre style=font-size:15px;>'.$_POST['description'].'</pre>';
                                        $message .= 'Priority: ' .$_POST['level'].'<br>';
                                        $message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
                                        $message .= 'URL: '.$row_info['url'].'<br><br>';
                                        $message .= 'Regards<br>';
                                        $message .= $row_name['name'];
                                        $message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
                                        $from = $_POST['cust_id'];
                                        //echo $from;
                                        //echo $message;
                                           $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
                                           $headers .= "CC: ".$email."\r\n";
                                           //echo $email;
                                            $headers .= "Content-type: text/html\r\n";
                                        mail($to,$subject,$message,$headers);
                                        }
                                        }
                                        }
                                          $check++;
                                            }
                                          fclose($handle);
                                          echo "Data uploaded Sussessfully";
                                            
                                          }
                                          else
                                          {
                                            echo "Invalid File...";
                                          }
                                          
                                        }

                                        ?>
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Tickets </h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    <!---
                     <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                    -->

                    <!--<div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>-->
                  </div>
                  <!--code start for ticket view-->
<!--                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-bordered table-hover">
                            <thead>
                           -->
<!--start code for delete records ajax-->                            
<script type="text/javascript">

$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
    }

});
    $(this).parents(".record").animate({ backgroundColor: "#fbc7c7" }, "fast")
    .animate({ opacity: "hide" }, "slow");

    $(element).closest('tr').remove();
}

return false;
});
});

</script>
<!--end code for delete records ajax-->
                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID</th>
                                          <th>Customer Name</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Date Opened</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php

$qrytrans="select * from support_tktdetails $aaa";
$result1=  mysqli_query($conn, $qrytrans);          
$a = mysqli_num_rows($result1);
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
$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,15";
//echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
  echo "<tr";
      if ($o==0)
    {
        
    
        $o=1;
    }
    else
    {
    //echo' style="background-color:#cfeafc; "';
        $o=0;
    }

  $qry_name = "select name, userid from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);


  $customer_name = $row_name['name'];

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
  $tkt_id = $row['tkt_id'];
  ?>
  <tr>
    <td class="text-center"><?=$tkt_id;?></td>
    <td><?=mb_substr($customer_name,0,17);?></td>
    <td><?=$department;?></td>
    <td><?=mb_substr($subject,0,25);?></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?=$date;?></td>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id;?>' class=''> <i class='fa fa-edit'></i> Edit</a></li>
        <li><a href="#"> Delete</a></li>
      </ul>
    </td>
  </tr>

<?php
}

?>

                       
                           <tbody>
                        </table>
                    </div>

                    <!--
                    <div class="row">
                      <div class="col-md-5 col-sm-12">

                      <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                          <?php 
                          $start=$s+1; 
                          if($a>$start+15){
                            $end=$start+14; 
                          } else{
                            $end=$a;
                          }
                          if($a=='0'){
                            $start1 = '0';
                          } else {
                            $start1 = $start;
                          }
                          echo "Showing $start1 to $end of $a entries"; ?>
                      </div>
                    </div>

                      <div class="col-md-7 col-sm-12">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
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
   if($i>=($_REQUEST['p']-2) && $i<=($_REQUEST['p']+2) )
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
                  -->
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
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
</script>