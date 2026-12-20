<!DOCTYPE html>
<?php
include_once('chklogin.php');

  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/customer/List Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                
        
      $qry_status="select distinct status from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by status";
      $rs_status = $conn->query($qry_status);
      $status='';
      while($row_status = $rs_status->fetch_assoc())
      {
          $status.='<option>'.$row_status['status'].'</option>';
      }
      
      $qry_department="select distinct department from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by department";
      $rs_department = $conn->query($qry_department);
      $department='';
      while($row_department = $rs_department->fetch_assoc())
      {
          $department.='<option>'.$row_department['department'].'</option>';
      }
      
      $qry_level="select distinct level from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by level";
      $rs_level = $conn->query($qry_level);
      $level='';
      while($row_level = $rs_level->fetch_assoc())
      {
          $level.='<option>'.$row_level['level'].'</option>';
      }
    
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
        
if(isset($_GET['search']))
{
  $aaa="where date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and tkt_id like '%".$_GET['tkt_id']."%' and status like '". mysql_real_escape_string($_GET['status'])."%' and department like '%".  mysql_real_escape_string($_GET['department'])."%' and level like '%".  mysql_real_escape_string($_GET['level'])."%' and company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."'";
  
}
else {
  $aaa="where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."'";

}		
	?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  
  <script>
  window.onload = function() {

          //Get a reference to the link on the page
          // with an id of "mylink"
          var a = document.getElementById("mylink");
 a.onclick = myFunction();
  
function myFunction() {
  
    var x;
    if (confirm("Are you sure to Delete") == true) {
        window.location = 'dltc_cus.php'; 
    } else {
       window.location = 'index.php?p=1'; 
    
    }
    
}
</script>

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
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script> 
  </head>
  <body>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="height: auto;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Manage Tickets</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Tickets</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <!-- <li class="cus-btn"><a href="add_ticket.php"><i class="fa fa-plus"></i></a></li> -->
    
  
          </ul>
        </section>


        <div class="col-md-12">
          <section class="search" style="margin:25px 0px;">
          
            <form method="get" action="list_ticket.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-1 no-padding">
                <div class="form-group">
                   <input type="hidden" name="p" value="1">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <div class="col-md-2 no-padding-right">
               <div class="form-group">
               <select name="status" class="form-control" ><option value="%%">-- Select Status --</option><?php echo $status ?></select>
                </div> 
              </div>
              <div class="col-md-2 no-padding-right">
               <div class="form-group">
               <select name="department" class="form-control" ><option value="%%">-- Select Department --</option><?php echo $department ?></select>
                </div> 
              </div>
              <div class="col-md-2 no-padding-right">  
                <div class="form-group">
                  <select name="level" class="form-control" ><option value="%%">-- Select Priority --</option><?php echo $level ?></select>
                </div>
              </div>
<!--            <div class="col-md-2">
                <div class="form-group">
                  <label class="control-label">Invoice Date</label>
                  <input class="form-control no-border-radius" id="s_date" name="p_date" autocomplete="off" required type="text">
                </div>
              </div>-->
              <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" placeholder="Select End Date">
                </div>
              </div>
              
              <div class="col-md-1 no-padding-right">
                <div class="form-group">
                  <input type="submit" name="search" value="Search" class="btn blue">
                </div>
              </div>

            </form>

          </section>
        </div>

    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Tickets
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                     <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>

                    <!--<div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>-->
                  </div>
                  <!--code start for ticket view-->
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-bordered table-hover">
                            <thead>
                            <!--<script type="text/javascript">
                              function delete_id(id)
                                  {
                                       if(confirm('Are You Sure To Delete This Record ?'))
                                       {
                                          window.location.href='support_ticket_delete.php?delete_id='+id;
                                       }
                                  }
                            </script>-->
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
                              <tr>
                                <th>Ticket ID</th>
								<th>Priority</th>
								<th>Date Opened</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Department</th>
                                <th>Escalation</th>
								<th>Service</th>
                                <th>Category</th>
                                <th>Action</th>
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

while ($rowtrans = mysqli_fetch_array($rstrans))
{
  
if($rowtrans['esc_lvl']==4)
  {
  $level='Level-4';
  }
  elseif($rowtrans['esc_lvl']==3)
  {
  $level='Level-3';
  }
  elseif($rowtrans['esc_lvl']==2)
  {
  $level='Level-2';
  }
  elseif($rowtrans['esc_lvl']==1 || $rowtrans['esc_lvl']==0)
  {
  $level='Level-1';
  }
$tkt_id = $rowtrans['tkt_id'];
echo"<td>".$rowtrans['tkt_id']."</td>";   
//}
echo"<td><span class='active'>".$rowtrans['level']."</span></td><td>".$rowtrans['date']."</td>";
echo "<td title='".$rowtrans['subject']."'>".substr($rowtrans['subject'],0,25)."</td><td><span class='active'>".$rowtrans['status']."</span></td>";
  
echo "<td title='".$rowtrans['department']."'>".substr($rowtrans['department'],0,18)."</td><td>".$level."</td><td title='".$rowtrans['service']."'>".substr($rowtrans['service'],0,20)."</td><td title='".$rowtrans['category']."'>".substr($rowtrans['category'],0,20)."</td>";
echo "<td><a href='view_ticket.php?id=".$tkt_id."' class='DTTT_button_small'> <i class='fa fa-eye'></i></a>";
echo "<a href='edit_ticket.php?id=".$tkt_id."' class='DTTT_button_small'> <i class='fa fa-edit'></i></a></td>";
echo "</tr>";



}

?>






                                
                               
                                <!--<tr>
                                <td>Client (client)</td>
                                <td>Support</td>
                                <td>How to install your application? </td>
                                <td><span class="active">Open</span></td>
                                <td><span class="active">High</span></td>
                                <td>01 Aug 2015,05:58 AM</td>
                                <td>
                                  <a href="" class="DTTT_button_small"> <i class="fa fa-eye"></i></a> 
                                  <a href="view_ticket.php" class="DTTT_button_small"> <i class="fa fa-edit"></i></a>
                                  <a href="" class="DTTT_button_small"> <i class="fa fa-trash-o"></i></a>
                                </td>
                                </tr>-->
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                      <div class="col-md-5 col-sm-12">

                      <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                          <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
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
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
      <script>
      $(document).ready(function () { 
    
$('#s_date').datepick({dateFormat: 'yyyy-mm-dd'});
//$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
//$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#s_date').datepick();
$('#e_date').datepick();

}); 
      </script>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>