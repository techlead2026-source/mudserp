<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
{
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

        // BEGIN select list code of reports
        $qry_report="select report_name,page_name from support_report_select";
        $rs_report = mysql_query($qry_report) or die (mysql_error($db));
        $select_report='<option value="">Select Report Type</option>';
        while($row_report = mysql_fetch_assoc($rs_report))
        {
         $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
        }
        // END select list code of reports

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
   
      $menu_active="sales_person_report";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 
         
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
    $join = '';
    if(isset($_GET['search']))
    {
        if($s_date!='1970-01-01'){
            $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
        }
        $ad='';
        if($_GET['level']){
          $ad="level='".$_GET['level']."' and ";  
        }
        if($_GET['status']){
            $ad="status='".$_GET['status']."' and ";
            //          $ad="status !='Closed' and ";  
        }
        if($_GET['converter']){
            $ad="converter='".$_GET['converter']."' and ";
            //$ad="status !='Closed' and ";  
        }
        $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and support_tktdetails.company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
        $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
    }
    if (isset($_GET['keyword'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and userid='".$_SESSION['userid']."'";
}
    elseif (isset($_GET['keyword'])) 
    {
        $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and userid='".$_SESSION['userid']."'";
    } 
    else 
    {
       $aaa="where company_id='".$_SESSION['company_id']."'";
            
    }
    ?>

<script>
    /*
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
}
*/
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
        xmlhttp.open("GET", "getuser.php?q=" + str, true);
        xmlhttp.send();
    }
}
</script>

<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
    $('#s_date').datepick({
        dateFormat: 'dd-mm-yyyy'
    });
    $('#e_date').datepick({
        dateFormat: 'dd-mm-yyyy'
    });
    $('#s_date').datepick();
    $('#e_date').datepick();
});
</script>
<!-- Content Wrapper. Contains page content -->
<!----- Pagination ---->

<section class="content-header col-md-12">
<div class="row">
<?php
   
    $join = '';
    if(isset($_GET['search']))
    {
        if($s_date!='1970-01-01'){
            $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
        }
        $ad='';
        if($_GET['level']){
          $ad="level='".$_GET['level']."' and ";  
        }
        if($_GET['status']){
            $ad="status='".$_GET['status']."' and ";
            //          $ad="status !='Closed' and ";  
        }
        if($_GET['converter']){
            $ad="converter='".$_GET['converter']."' and ";
            //$ad="status !='Closed' and ";  
        } else {
          $ad="converter='".$_SESSION['user_id']."' and ";
        }
        $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and support_tktdetails.company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
        $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
    }
    elseif (isset($_GET['c_search'])) 
    {
        $ad="converter='".$_SESSION['user_id']."' and ";
        $aaa="where ( $ad tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and support_tktdetails.company_id='".$_SESSION['company_id']."'";
        $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
    } 
    else 
    {
      
      $aaa="where converter='".$_SESSION['user_id']."' and  support_tktdetails.company_id='".$_SESSION['company_id']."'";
      $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
            
    }
?>



    
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $join $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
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
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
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
            <div class="row">
                <div class="col-md-6">

                </div>
               <!--  <div class="col-md-6">
                    <form method="post" action="report_select.php" >
                        <div class="form-group mar-b-0">
                            <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </form>
                </div> -->
            </div>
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
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'sales_person_report'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'sales_person_report' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','sales_person_report', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('sales_person_report.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'sales_person_report'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="sales_person_report.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>


              <?php if( in_array('1', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                    </div>
                </div>
                <?php } ?>

                <?php if( in_array('2', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <select name="userid" class="form-control js-example-diacritics select2">
                            <option value="">Select Customer Name</option>
                            <?php echo $cus ?>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <?php if( in_array('3', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                            <option value="">Select Product / Service</option><?php echo $pro ?>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <?php if( in_array('4', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">

                        <select name="assign_to" class="form-control js-example-diacritics select2">
                            <option value="">Select Assign Name</option>
                            <option value="Not Assigned">Not Assigned</option>
                            <?php echo $assign_to_cust ?>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <select class="form-control js-example-diacritics select2" placeholder="Select Status" name="status">
                            <option value="">Select Status</option>
                            <?php echo $status_ticket; ?>
                        </select>
                    </div>
                </div>
                <?php } ?>
                <?php if( in_array('6', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                      <select class="form-control select2" name="converter">
                        <option value="">Sales Person</option>
                        <?php 
                          $access="select * from user  where lead = 'yes' AND company='".$_SESSION['company']."'";
                          $result2=  mysql_query($access);
                          while ($row = mysql_fetch_array($result2)){ ?>
                            <option <?php if($row['userid'] == $rowre['converter']){ echo "selected"; } ?> value="<?=$row['userid'];?>"><?=$row['name'];?></option>
                          <?php } ?>
                      </select>
                    </div>
                </div>
                <?php } ?>
                <?php if( in_array('7', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <input type="text" name="s_date" id="s_date" class="form-control"
                            placeholder="Select Start Date">
                    </div>
                </div>
                <?php } ?>
                <?php if( in_array('8', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left"> 
                    <div class="form-group">
                        <input type="text" name="e_date" id="e_date" class="form-control"
                            value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                    </div>
                </div>
                <?php } ?>

              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?>  value="15"> 15 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?>  value="30"> 30 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?>  value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assign Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Sales Person</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

            

          </section>
        </div>
    
        </div>
        </section>


<!------------>
    
    





    

    <?php
   
    // $join = '';
    // if(isset($_GET['search']))
    // {
    //     if($s_date!='1970-01-01'){
    //         $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    //     }
    //     $ad='';
    //     if($_GET['level']){
    //       $ad="level='".$_GET['level']."' and ";  
    //     }
    //     if($_GET['status']){
    //         $ad="status='".$_GET['status']."' and ";
    //         //          $ad="status !='Closed' and ";  
    //     }
    //     if($_GET['converter']){
    //         $ad="converter='".$_GET['converter']."' and ";
    //         //$ad="status !='Closed' and ";  
    //     } else {
    //       $ad="converter='".$_SESSION['user_id']."' and ";
    //     }
    //     $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and support_tktdetails.company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
    //     $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
    // }
    // elseif (isset($_GET['c_search'])) 
    // {
    //     $ad="converter='".$_SESSION['user_id']."' and ";
    //     $aaa="where ( $ad tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and support_tktdetails.company_id='".$_SESSION['company_id']."'";
    //     $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
    // } 
    // else 
    // {
      
    //   $aaa="where converter='".$_SESSION['user_id']."' and  support_tktdetails.company_id='".$_SESSION['company_id']."'";
    //   $join = 'JOIN customer ON customer.email=support_tktdetails.cust_id';
            
    // }
?>


    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--BEGIN SAMPLE TABLE PORTLET-->
                    
                    <div class="box box-primary">
                        <div class="box-header">
                            <div class="caption pull-left">
                            <h4 class="box-title">Sales Person Report</h4>
                            </div>
                            <?php
                                $qry_total="select * from support_tktdetails $join $aaa";
                                $data = mysqli_query($conn, $qry_total);
                                $total_records = mysqli_num_rows($data);

                            ?>
                            <div class="caption pull-right">
                                Total Records: <?php echo $total_records; ?>
                            </div>

                        </div>
                        <div class="box-body">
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
                                            $(".delbutton").click(function() {
                                                var element = $(this);
                                                var del_id = element.attr("id");
                                                var info = 'id=' + del_id;
                                                if (confirm(
                                                        "Are you sure you want to delete this Record?"
                                                        )) {
                                                    $.ajax({
                                                        type: "GET",
                                                        url: "support_ticket_delete.php",
                                                        data: info,
                                                        success: function() {}

                                                    });
                                                    $(this).parents(".record").animate({
                                                            backgroundColor: "#fbc7c7"
                                                        }, "fast")
                                                        .animate({
                                                            opacity: "hide"
                                                        }, "slow");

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
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $qrytrans="select * from support_tktdetails $join $aaa";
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
                                                    $qrytrans="select * from support_tktdetails $join $aaa order by tkt_id DESC limit $s,15";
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
                                                      <td>$date</td>");
                                                      ?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['tkt_id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['tkt_id'];?>">
        <li><a href='edit_ticket.php?id=<?=$row['tkt_id'];?>' class='' title='View'> <i class='fa fa-pencil'></i>View Ticket History</a></li>
        <!-- <li><a  href='#' id='<?=$row['tkt_id'];?>' title='Click To Delete' class='' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li> -->
      </ul>
    </td>

    <?php 
                                                      
                                                     
                                                    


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