<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Tickets History', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		
	  $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
	 
	 $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
	 
	 
	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	   $customer_id=$_REQUEST['customer_id'];
	    $customer_id_1 = base64_decode($customer_id, TRUE);
	  $qrytra="select * from customer where sno='".$customer_id_1."' and company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus=$customer_name='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $customer_name=$rst['name'];
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date'])); 
                if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $s_date = (date('Y')-1)."-03-31";
                    $e_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $s_date = date('Y')."-03-31";
                    $e_date = (date('Y')+1)."-04-01";
                } 
		if(isset($_REQUEST['e_date']))
		{
                    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		} 
		if($_REQUEST['s_date'] !='')
		{
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		} 
               
//                echo "dsfsdfsdf";         
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
                $customer_id=$_REQUEST['customer_id'];
	    $customer_id_1 = base64_decode($customer_id, TRUE);
             $qrytra="select * from customer where sno='".$customer_id_1."' and company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
       while($rst = mysql_fetch_assoc($rstr))
      {
            $customer_email=$rst['email'];
       }
                if(isset($_GET['search']))
        {
        if($s_date !='1970-01-01'){
            $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
        }
           $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%' and level like '%".$_GET['level']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and  cust_id='".$customer_email."'";
    }
 
  elseif (isset($_GET['c_search'])) {
 
    $aaa="where  cust_id='".$customer_email."' and (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
    } 
        else 
        {
           $aaa="where cust_id='".$customer_email."' and company_id='".$_SESSION['company_id']."'";
                
        }
//           
    $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
    ?>
    <!----------------------- Start : Your page Content ----------------------->

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Tickets History</li>
            </ol>
        </section>
        <section class="content-header">
            <div class="col-md-8">
                <h1>Tickets History</h1>
            </div>
<!--            <div class="col-md-4">
                <ul class="nav navbar-nav navbar-right">
                    <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="print_pdf.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> 
                </ul>
              </div>-->
            
        </section>
        <!-- BEGIN TAB SECTION-->
     
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        
                        
            <form class="mart15" method="get" action="tickets-history.php?p=1" name="seach-box" id="search-box">
                <div class="col-md-2 no-padding">
                    <div class="form-group">
                       <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                      <input type="hidden" name="p" value="1">
                       <input type="hidden" name="customer_id" value="<?php echo $_REQUEST['customer_id'];?>">

                    </div>
                </div>
                <div class="col-md-2 no-padding">
                    <div class="form-group">
                        <!--<label for="level" class="control-label">Select Priority Level</label>-->
                    <select name="level" class="form-control">
                      <option value="%%">Select Priority Level</option>
                      <option>Critical</option>
                      <option>High</option>
                      <option>Medium</option>
                      <option>Low</option>
                      <option>Very Low</option>
                    </select>
 
                    </div>
                </div>
                
               
              
              <div class="col-md-2 no-padding-right">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
              
              <div classs="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="submit" name="search" value="Search" class="btn blue">
                </div>
              </div>

            </form>

                      
                    </div>
                     
   <?php $cus_sno = base64_encode($rowtrans['sno']); ?>                 
                    <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li>
                      <a href="customers.php?p=1">Customer List Management</a>
                  </li>
                  <li class="">
                      <a href="customer_invoices.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Sales Invoices</a>
                  </li>
                                                 
                 <li class="active">
                      <a href="tickets-history.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Service Tickets History</a>
                  </li>
                      
                <li class="">
                      <a href="inventory-sold.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Inventory Sold</a>
                   </li>
                
                
                
                </ul>
              </div>
            </div>
          </div>
        </section>
    
      
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Ticket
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
                   <!--  <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">  -->
                                  <table class="table table-hover" id="list_Ticket"> 
                                        <thead>
                            <tr>
                                <th>Tkt ID</th>
                                <th>Customer Name</th>
                                <th>Department</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Date Opened</th>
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
//echo $row['date'];

//$sql = "select * from expense limit $page1, 3";
//$result = mysqli_query($conn, $sql);
//while($row = mysqli_fetch_array($result))
//{
  $qry_name = "select name, userid from customer where email='".$row['cust_id']."'";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);


  $customer_name = $row_name['name'];

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
  $tkt_id = $row['tkt_id'];

echo("
  <tr>
  <td>$tkt_id</td>
  <td>".mb_substr($customer_name,0,17)."</td>
  <td>$department</td>
  <td>".mb_substr($subject,0,25)."</td>
  <td><span class='active'>$status</span></td>
  <td><span class='active'>$level</span></td>
  <td>$date</td>
  
 
 <td style='width:70px'>

  <a   href='edit_ticket.php?id=".$tkt_id."' class='btn btn-default btn-xs'> <i class='fa fa-edit'></i></a>
 
  </td>
  
  ");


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
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>