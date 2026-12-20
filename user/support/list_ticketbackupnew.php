<!DOCTYPE html>

<?php
include_once('chklogin.php');
  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name asc";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }
         
      $qrycat = "select * from pr_category where company='".$_SESSION['company']."' order by name asc";
      $rscat = mysqli_query($conn, $qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = mysqli_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
    
      $qryacc_n="select * from account_name order by name asc";
      $rsacc_n = mysqli_query($conn, $qryacc_n) or die (mysqli_error($conn));

      $acc_n='';
      while($rowacc_n = mysqli_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }
   
      $qryacc_t="select * from account_type order by name asc";
      $rsacc_t = mysqli_query($conn, $qryacc_t) or die (mysqli_error($conn));

      $acc_t='';
      while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
      }
     
      $qrypro="select * from products where company='".$_SESSION['company']."' order by product asc";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
      $qrytra="select * from services where company='".$_SESSION['company']."' order by service asc";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
      $qrytra="select * from customer where company='".$_SESSION['company']."' order by name asc";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
    
      $qrytra="select * from bank where company='".$_SESSION['company']."' order by name asc";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $bank='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }

      $assign_to_cust="";
      $assgn="select name, userid from user where company='".$_SESSION['company']."' order by name asc";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.$assgn2['name'].'</option>';
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status ASC";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn2['status'].'">'.$assgn2['status'].'</option>';
      }

   $menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>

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
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
<?php
    if(isset($_GET['tkt_id']))
      {
        $tkt_id = $_GET['tkt_id'];
      }
      else
      {
        $tkt_id='';
      }

    if(isset($_GET['userid']))
      {
        $userid = $_GET['userid'];
      }
      else
      {
        $userid='';
      }

    if(isset($_GET['service']))
      {
        $service = $_GET['service'];
      }
      else
      {
        $service='';
      }
      
   if(isset($_GET['s_date']))
      {
        $s_date = date('Y-m-d',strtotime($_GET['s_date']));
      }
      else
      {
        $s_date='';
      }

    if(isset($_GET['e_date']))
      {
        $e_date = date('Y-m-d',strtotime($_GET['e_date']));
      }
      else
      {
        $dateto=date('Y-m-d');
		$e_date = date('Y-m-d');
      }
?>          
<section class="content-header col-md-12">
<?php

if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}
    

    
    if(isset($_GET['search']))
        {
         $ad='';
        if($_GET['level']){
          $ad="level='".$_GET['level']."' and ";  
        }
        if($_GET['status']){
             $ad="status='".$_GET['status']."' and ";
//          $ad="status !='Closed' and ";  
        }
    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
    $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";

           // $aaa="where department like '".$user_department."' and $ad esc_lvl like '".$user_esc_lvl."' and date(date) between '".$s_date."' and '".$e_date."' and tkt_id like '%".$_GET['tkt_id']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
            
        }
        else 
        {

           $aaa="where department like '".$user_department."' and esc_lvl like '".$user_esc_lvl."' and company_id='".$_SESSION['company_id']."'";
         // echo $aaa;
        }

        if($user_esc_lvl == '2'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
// echo $aaa;
        }

        if($user_esc_lvl == '3'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
// echo $aaa;
 
        }
?>
           
           
          
        </section>




        <div class="col-md-12">
          <!-- <br> -->





          <!----- Pagination Start ---->

     <?php 

        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "2";
        }

        $qrytrans="select * from support_tktdetails $aaa";

        // echo $qrytrans;
        $result1=  mysqli_query($conn, $qrytrans);
// echo $a;
        $a = mysqli_num_rows($result1);

        $max= ceil($a/$r_page);
        // echo $max;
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            echo $a;
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        // $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];

        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?> 





        <div class="col-md-12 pagination_new">
          <div class="col-md-5 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>

          
          <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <ul style="list-style: none;padding: 0px;"> 
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>
               
            <li>
            <form role="form" method="get" action="export_amc.php" >

                <input type="hidden" name="Distributor" value="">
                <input type="hidden" name="product_name" value="">
                <input type="hidden" name="status"  value="">
                <input type="hidden" name="s_date" value="">
                <input type="hidden" name="e_date" value="">
                

                 <ul style="list-style: none;padding: 0px;"> 
                   <!--  <button type="submit" class="btn_download" value="Export Customer Details" name="export"><i class="fa fa-download"></i> Download Tickets</button> -->


                     <a href="support_ticket_export.php" class="btn_download" value="Export Customer Details"><i
                        class="fa fa-download"></i> Download Tickets</a>
                
               </ul>
                
                <!-- <button type="submit" class="btn_download" value="Export Customer Details" name="export"><i class="fa fa-download"></i> Download Tickets</button> -->
                </li>
                 </ul>
            </form>
            
            </li>
           </ul>
          </div>
        </div>
        <!--- Pagination #END --->
         <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>


          <section class="search" >
          
            <form method="get" action="list_ticket.php?p=1" name="seach-box" id="search-box">

               <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keyword">
                </div>
              </div>

              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1"> 
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?>

              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-right">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value=""> Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <?php } ?>


               <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-right">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product/ Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>

              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-right">
               <div class="form-group">               
                  <select name="assign_to" class="form-control js-example-diacritics select2">
                    <option value=""> Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>
              <?php } ?>

              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <select class="form-control js-example-diacritics select2" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>


              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
               <?php } ?>


              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
            <?php } ?>

                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="2"> 2 Records Per Page</option>
                    <option value="3"> 3 Records Per Page</option>
                    <option value="5"> 5 Records Per Page</option>
                  </select>
                </div>
              </div>
              

              <div class="col-md-1 no-padding-right">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

              
            <!--   <div classs="col-md-2 no-padding-right">
                <div class="form-group">
                  <input type="submit" name="search" value="Search" class="btn blue">
                </div>
              </div> -->


           
            </form>

          </section>
        </div>

    

<!-- <?php
    
    if(isset($_GET['search']))
        {
         $ad='';
        if($_GET['level']){
          $ad="level='".$_GET['level']."' and ";  
        }
        if($_GET['status']){
             $ad="status='".$_GET['status']."' and ";
//          $ad="status !='Closed' and ";  
        }
           $aaa="where department like '".$user_department."' and $ad esc_lvl like '".$user_esc_lvl."' and date(date) between '".$s_date."' and '".$e_date."' and tkt_id like '%".$_GET['tkt_id']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
                  
        }
        else 
        {
           $aaa="where department like '".$user_department."' and esc_lvl like '".$user_esc_lvl."' and company_id='".$_SESSION['company_id']."'";
                
        }

        if($user_esc_lvl == '2'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        }

        if($user_esc_lvl == '3'){
          $aaa= $aaa. " and assign_to = '".$_SESSION['user_id']."'";
        }
?> -->
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->







                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <i class=""></i>Manage Tickets
                    </div>
                    
                   <?php
                   // echo "qry_total";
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
                            
                          <div class="">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                        <thead>                                                         
                                           <tr>
                                           <th>Ticket ID</th>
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

 $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";
 // echo $qrytrans;
 $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


 // $rstrans = $conn->query($qrytrans);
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
    // echo' style="background-color:#cfeafc; "';
        $o=0;
    }

}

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
$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";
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
  $contact_person = $row_name['userid'];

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
    <td><?=$contact_person;?></td>
    <td><?=$department;?></td>
    <td><a href="edit_ticket.php?id=<?=$tkt_id;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?=$date;?></td>
  
  <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
<!--         <li><a  href='#' id='<?=$row['tkt_id'];?>' title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
 -->      </ul>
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