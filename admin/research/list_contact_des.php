<!DOCTYPE html>
<?php


include_once('chklogin.php');
  
  if ($val==1)
    {


        // print_r($_POST);
        // die();

        if (isset($_POST['assign'])) {
          # code...


       if (!empty($_POST['check_list'])) {

      // Loop to store and display values of individual checked checkbox.       
      $i = 0;
      //echo "<script>alert ('slect check box ') ;</script>"

      foreach ($_POST['check_list'] as $selected) {
        $query3 = "update research_contact_details set assign_to='" . mysql_real_escape_string($_POST['s_name']) . "',assign_date='" . date('Y-m-d H:i:s') . "' where sno ='" . $selected . "' ";
        //echo $query3;
        $rstrans3 = mysql_query($query3, $db) or die(mysql_error($db));
          }
          echo "<script>alert('Contact Assigned Successfully');</script>";
          echo "<script>history.back();</script>";
        } else {
          echo "<script>alert('Please select atleast one Contact to assign.');</script>";
          echo "<script>history.back();</script>";
        }
        }
        
    
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   




      if (isset($_GET['search'])) {
        # code...


        if ($_GET['company_name']) {
          $aaa .= "and company_name = '".$_GET['company_name']."' ";
        }


        if ($_GET['Address']) {
          $aaa .= "and address = '".$_GET['Address']."' ";
        }


        if ($_GET['follio']) {
          $aaa .= " and follio_no  = '".$_GET['follio']."' ";
        }

        if ($_GET['pin_code']) {
          $aaa .= " and pin_code  = '".$_GET['pin_code']."' ";
        }

        if ($_GET['invester_first_name']) {
          $aaa .= " and invester_first_name  = '".$_GET['invester_first_name']."' ";
        }

      if ($_GET['invester_middle_name']) {
          $aaa .= " and invester_middle_name  = '".$_GET['invester_middle_name']."' ";
        }

      if ($_GET['father_first_name']) {
          $aaa .= " and fh_first_name  = '".$_GET['father_first_name']."' ";
        }

        
      if ($_GET['state']) {
          $aaa .= " and state  = '".$_GET['state']."' ";
        }

        
      if ($_GET['country']) {
          $aaa .= " and country  = '".$_GET['country']."' ";
        }

         
      if ($_GET['no_of_share']) {
          $aaa .= " and no_of_shares  = '".$_GET['no_of_share']."' ";
        }

      if ($_GET['email']) {
          $aaa .= " and email  = '".$_GET['email']."' ";
        }
         
      if ($_GET['mobile_no']) {
          $aaa .= " and contact   = '".$_GET['mobile_no']."' ";
        }
        
        //    }else{
        // $aaa="where company_id='".$_SESSION['company_id']."'";

      }



      if (isset($_POST['submit'])) {

        $lead_add = 0;
        $variable = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30);
        foreach ($variable as $key => $value) { 
          $invester_first_name = $_POST['invester_first_name'.$value];
                    $ad_to_cart = $_POST['ad_to_cart'.$value];

          if ($ad_to_cart == "on") {

                        if ($lead_add == 0) {

                            $query = "Insert  lead_info SET 
        person_name = '".$_POST['invester_first_name'.$value]."',
        email = '".$_POST['email'.$value]."',
        contact = '".$_POST['contact'.$value]."',
        lead_company = '".$_POST['company_name'.$value]."',
        date = '".date('Y-m-d')."',
        last_update = '".date('Y-m-d H:i:s')."',
        research_id = '".$_POST['sno']."',
        assign_to = '".$_SESSION['user_id']."',
        lead_adder = '".$_SESSION['user_id']."',
        status = 'New Lead',
        product = 'ROS HV',
        company = '".$_SESSION['company']."'
         "; 


        $rstrans = $conn->query($query);
          $last_id = $conn->insert_id;

                          $lead_add= 1;
                        }
           
              $email = $_POST['email'.$value];
              $contact = $_POST['contact'.$value];
              $company_name = $_POST['company_name'.$value];
              $sno = $_POST['sno'.$value];
              $date_of_transfer_ief = $_POST['date_of_transfer_ief'.$value];
              $ief_type = $_POST['ief_type'.$value];
              $iepf = $_POST['iepf'.$value];
              $valuation = $_POST['valuation'.$value];
              $live_share_price = $_POST['live_share_price'.$value];
              $script_code = $_POST['script_code'.$value];
              $cruent_share = $_POST['cruent_share'.$value];
              $split = $_POST['split'.$value];
              $purchase_date = $_POST['purchase_date'.$value];
              $email = $_POST['email'.$value];
              $contact = $_POST['contact'.$value];
              $status = $_POST['status'.$value];
              $no_of_shares = $_POST['no_of_shares'.$value];
              $account_no = $_POST['account_no'.$value];
              $follio_no = $_POST['follio_no'.$value];
              $pin_code = $_POST['pin_code'.$value];
              $district = $_POST['district'.$value];
              $state = $_POST['state'.$value];
              $country = $_POST['country'.$value];
              $address = $_POST['address'.$value];
              $fh_last_name = $_POST['fh_last_name'.$value];
              $fh_middle_name = $_POST['fh_middle_name'.$value];
              $fh_first_name = $_POST['fh_first_name'.$value];
              $invester_last_name = $_POST['invester_last_name'.$value];
              $invester_middle_name = $_POST['invester_middle_name'.$value];
              $invester_first_name = $_POST['invester_first_name'.$value];
              $company_name = $_POST['company_name'.$value];
           

                    $query = "Insert  lead_research_convert SET 
                    company_name = '".$company_name."',
                    invester_first_name = '".$invester_first_name."',
                    invester_middle_name = '".$invester_middle_name."',
                    invester_last_name = '".$invester_last_name."',
                    fh_first_name = '".$fh_first_name."',
                    fh_middle_name = '".$fh_middle_name."',
                    fh_last_name = '".$fh_last_name."',
                    address = '".$address."',
                    country = '".$country."',
                    district = '".$district."',
                    pin_code = '".$pin_code."',
                    follio_no = '".$follio_no."',
                    state = '".$state."',
                    account_no = '".$account_no."',
                    no_of_shares = '".$no_of_shares."',
                    status = '".$status."',
                    contact = '".$contact."',
                    email = '".$email."',
                    purchase_date = '".$purchase_date."',
                    split = '".$split."',
                    cruent_share = '".$cruent_share."',
                    script_code = '".$script_code."',
                    live_share_price = '".$live_share_price."',
                    valuation = '".$valuation."',
                    iepf = '".$iepf."',
                    date_of_transfer_ief = '".$date_of_transfer_ief."',
                    ief_type = '".$ief_type."',
                    company_id = '".$_SESSION['company_id']."',
                    company = '".$_SESSION['company']."',
                    user_id = '".$_SESSION['user_id']."',
                    researh_id = '".$sno."',
                    lead_id = '".$last_id."',
                    created_date = '".date('Y-m-d')."'
                          "; 


                    $rstrans = $conn->query($query);



                     $query = "update  research_contact_details SET 
                    add_to_cart = 'Lead_convert' 
                    where sno  = '".$sno."'
                     ";
                    $rstrans = $conn->query($query);



          }

        }

        print'<script>alert ("Lead Add Successfully ");</script>'; 
        echo "<script>window.location.assign('list_contact_cart.php');</script>";
    }


    if (isset($_POST['remove'])) {
      # code...


        $variable = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30);
        foreach ($variable as $key => $value) { 
          $ad_to_cart = $_POST['ad_to_cart'.$value];
                    $sno = $_POST['sno'.$value];


          if ($ad_to_cart  == "on") {
            
       $query = "update  research_contact_details SET 
        add_to_cart = '' 
        where sno  = '".$sno."'
         ";

        $rstrans = $conn->query($query);
        
      }
      }

         print'<script>alert ("Cart Remove Successfully ");</script>'; 
        echo "<script>window.location.assign('list_contact_cart.php');</script>";
    }


		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================//

	?>

<script type="text/javascript">
$(document).ready(function(){   

//================== Select All =================
    $('#setall').click(function() {
            var checkedStatus = this.checked;
            $('#example1 tbody tr').find('td input[name="check_list[]"]').each(function() {
                    $(this).prop('checked', checkedStatus);
            });
    });

});
</script>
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


<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header col-md-12">



       <?php

        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "500";
        }
        $qrytrans="select * from research_contact_details where company_id='".$_SESSION['company_id']."' $aaa";
        // print_r($qrytrans);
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
        { 
          $q= $p-1;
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










<?php


// if(isset($_GET['search'])){
//     if($s_date!='1970-01-01'){
//         $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
//     }
//     $ad='';
//     if($_GET['level']){
//       $ad="level='".$_GET['level']."' and ";  
//     }

//     if($_GET['status']){
//          $ad="status='".$_GET['status']."' and "; 
//     }
//     $aaa_key="";
//     if($_GET['keyword']){
//         $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
//    }
//    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'  ";
//    //  if($GET['tkt_id']) {

//    // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
//    // }
// } elseif (isset($_GET['c_search'])) {

//     $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
// } else {
//    $aaa="where company_id='".$_SESSION['company_id']."'";
            
// }

// print_r($aaa);
?>
  
</section>

       
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
        <!--- Pagination #END --->
        <section class="content-header">

             <h1>Manage Contacts List</h1>
          


        </section> <section class="tab-info">
            <div class="container-fluid">
                <div class="row">


                                      <div class="col-md-12 col-sm-12 col-xs-12">

                                        <form method="GET" action="list_contact_des.php?p=1">
                                          <input type="hidden" name="p" value="1">
                                          <div class="row">
                                            <div class="col-md-2">
                                                <select id="Filter1" name="company_name" class="form-control">
                                                  <option value="">Select Company</option>
                                                </select>
                                            </div>

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Address" type="" name="Address">
                                            </div>

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Follio No" type="" name="follio">
                                            </div>
                                            
                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Pin Code" type="" name="pin_code">
                                            </div>

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Invester First name" type="" name="invester_first_name">
                                            </div>

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Invester Middle name" type="" name="invester_middle_name">
                                            </div>
                                          </div>

                                          <br>
                                          
                                          <div class="row">

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="F/H First Name" type="" name="father_first_name">
                                            </div>


                                             <div class="col-md-2">
                                                <select id="Filter10" class="form-control" name="state">
                                                  <option value="">Select State</option>
                                                </select>
                                            </div>

                                             <div class="col-md-2">
                                                <select id="Filter9" class="form-control" name="country">
                                                  <option value="">Select Country</option>
                                                </select>
                                            </div>


                                              <div class="col-md-2">
                                                <input class="form-control" placeholder="No OF Share" type="" name="no_of_share">
                                            </div>



                                              <div class="col-md-2">
                                                <input class="form-control" placeholder="Email" type="" name="email">
                                            </div>

                                             <div class="col-md-2">
                                                <input class="form-control" placeholder="Mobile No" type="" name="mobile_no">
                                            </div>

                                          </div>


                                          <button name="search" class="btn btn-primary">Search</button>

                                        </form>



                                                                                <span id="filter_add"></span>
                                                                              </div>
                                                                              </div>
                                                                            </div>
                                                                          </section>

        <br>
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Contacts </h4>
                    </div>
                    
                  <!--   <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                     -->
                  </div>
<!--start code for delete records ajax-->                            
<script type="text/javascript">

$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
console.log(del_id);
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){
          // alert("Successfully Delete ");
          location.reload();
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




                                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                          <div class="box-body">

                                <div class="table-scrollable" >
                                    <table id="example1" class="table table-hover">
                                                                        <form method="POST" action="list_contact_des.php">

                                      <thead>   

                                        <tr>
                                          <th width="1">Convert<input type="checkbox" value="checkall" id="setall">All</th>
                                            <th>Company Name</th>
                                            <th>Assign</th>
                                          <th hidden="">Investor First Name</th>
                                          <th hidden="">Investor Middle Name</th>
                                          <th>Investor Last Name</th>
                                          <th >Father/Husband First Name</th>
                                          <th hidden="">Father/Husband Middle Name</th>
                                          <th hidden="">Father/Husband Last Name</th>
                                          <th>Address</th>
                                          <th>Country</th>
                                          <th>State</th>
                                          <th>District</th>
                                          <th>Pin Code</th>
                                          <th>Folio Number</th>
                                          <th>DP Id-Client Id-Account Number</th>
                                          <th>Number of shares</th>
                                          <th hidden="">Status</th>
                                          <th hidden="">Mobile no</th>
                                          <th hidden="">Email id</th>
                                          <th hidden="">Purchase Date</th>
                                          <th hidden="">Split</th>
                                          <th hidden="">Current Share</th>
                                          <th hidden="">Script Code</th>
                                          <th>Live Share price</th>
                                          <th>Valuation</th>
                                          <th>Select IEPF</th>
                                          <th>Date of Transfer to IEPF</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>

                                  <?php 


                                  //   if ($_GET['p']) {
                                  //   $k = $_GET['p'] -1;
                                  //   $s = $k * 490;
                                  // }


                                    $qrytransv2 = "SELECT * FROM research_contact_details where company_id='".$_SESSION['company_id']."' $aaa limit $s,490 ";

                                  // print_r($qrytransv2);



                                    $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $i = 1;
                                                      while ($row = mysql_fetch_assoc($rstransv2)) {

                                                          $user_id = $_SESSION['user_id'];

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {

        $contact = $row['contact'];
      
        $script_code = $row['script_code'];
    }else{
     
    $contact = $row['contact'];
    $contact = md5($contact);
    $script_code = $row['script_code'];
    $script_code = md5($script_code);

  }

    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['email_p'] == "yes" ) {
              $email = $row['email'];
    }else{
       $email = $row['email'];
    $email = md5($email);
    }

    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              $company_name = $row['company_name'];
    }else{
       $company_name = $row['company_name'];
    // $company_name = md5($company_name);
    } 

    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['follio_p'] == "yes" ) {
           $follio_no = $row['follio_no'];
    }else{
       $follio_no = $row['follio_no'];
     $follio_no = md5($follio_no);
    }


     $qrytransv21 = "SELECT * FROM script_master_bouns_year where script_namee='".$row['company_name']."'  ";
     // $qrytransv2 = "SELECT * FROM script_master_bouns_year where script_namee='ABB INDIA LIMITED'  ";
                                    $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                $row11 = mysql_fetch_assoc($rstransv21);


                                $count_arary = array(
                                  '1985',
                                  '1986',
                                  '1987',
                                  '1988',
                                  '1989',
                                  '1990',
                                  '1991',
                                  '1992',
                                  '1993',
                                  '1994',
                                  '1995',
                                  '1996',
                                  '1997',
                                  '1998',
                                  '1999',
                              );
                                $no_of_shares_final = 0;
                                // foreach ($count_arary as $key => $value) {
                                //   $s = $row1[$value];
                                //   // $s = 'M$1.34';
                                //     $s = explode('$',$s);
                                //     $type = $s[0];
                                //     if ($type == "M" or $type == "m") {
                                //       $no_of_shares_final += $s[1] *  $row['no_of_shares'];
                                // }
                   
                                $valuation_result = $row['no_of_shares'] * $row11['last_pricee'] ;

                                    ?>



                                  <tr>
                                      <input type="hidden" name="sno<?php echo $i; ?>" value="<?php echo $row['sno']; ?>">
                                    <td><input type="checkbox" id="check_list"   name="check_list[]" value="<?php echo $row['sno'] ?>"  ></td>
                                   <td> <?php echo $company_name; ?> </td>
                                    <td> <?php echo $row['assign_to'] ?> </td>
                                    <td> <?php echo $row['invester_first_name'] ?> </td>
                                    <td><?php echo $row['fh_first_name'] ?> </td>
                                    <td><?php echo $row['address'] ?> </td>
                                    <td><?php echo $row['country'] ?> </td>
                                    <td><?php echo $row['state'] ?> </td>
                                    <td><?php echo $row['district'] ?> </td>
                                    <td><?php echo $row['pin_code'] ?> </td>
                                    <td><?php echo $follio_no ?> </td>
                                    <td><?php echo $row['account_no'] ?> </td>
                                    <td><?php echo $row['no_of_shares'] ?> </td>
                                 
                                    <td><?php echo $row['live_share_price'] ?> </td>
                                    <td><?php echo $row['valuation'] ?> </td>
                                    <td><?php echo $row['ief_type'] ?> </td>
                                    <td><?php echo $row['date_of_transfer_ief'] ?> </td>
                                    <td><?php echo $row['found_or_not'] ?> </td>
                                  </tr>


                                <?php
                                $i++;

                                 }  ?>
                                </tbody>

                              </table>

<?php

$qry_level4="select name,userid from user where company_id='".$_SESSION['company_id']."'";
    $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
    while($row_level4=mysql_fetch_array($rs_level4))
  {
  $user .='<option value="'.$row_level4['userid'].'">'.$row_level4['userid'].'</option>';
  }
 ?>
                      <div class="form-group">
                          <select name="s_name" id="s_name" class="form-control" style="width:200px;float:left;margin-right:20px;" required>
                              <option value="">-- Select Name --</option>
                              <?php echo $user ?>
                          </select>
                      </div>


                                                                                                <button name="assign" class="btn btn-primary">Assign</button>
                                                                                                <!-- <button name="remove" class="btn btn-danger">Remove Cart</button> -->

                                  </form>

                              <script>
                              function ad_to_cart(sno){
                                                              $.ajax({
                                    url: "contacts_add_to_cart_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : sno,
                                        },
                                  })



                              }
                              </script>
                            </div>
            



                 <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php
                                            $start = $s + 1;
                                            if ($a > $start + 490) {
                                                $end = $start + 489;
                                            } else {
                                                $end = $a;
                                            }
                                            if ($end == "0") {
                                                $start = 0;
                                            }
                                            echo "Showing $start to $end of $a entries";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    $pag = "p=" . $_REQUEST["p"];
    $lop = $_REQUEST["p"] - 1;
    $pop = $_REQUEST["p"] + 1;
    $amla = "p=" . $lop;
    $amlp = "p=" . $pop;
    $frt = "p=1";
    $lst = "p=" . $max;

    echo "<li class='prev'><a href='" .
        str_replace($pag, $frt, $change) .
        "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST["p"] > 1) {
        echo "<li class='prev'><a href='" .
            str_replace($pag, $amla, $change) .
            "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    // for ($i = 1; $i <= $max; $i++) {
    //     if ($i >= $_REQUEST["p"] - 4 && $i <= $_REQUEST["p"] + 4) {
    //         $pag = "p=" . $_REQUEST["p"];
    //         $aml = "p=" . $i;
    //         if ($i == $_REQUEST["p"]) {
    //             $active = "active";
    //         } else {
    //             $active = "";
    //         }
    //         echo "<li class=$active><a href='" .
    //             str_replace($pag, $aml, $change) .
    //             "'>";
    //         echo $i;

    //         echo "</a></li>";
    //     }
    // }

    if ($_REQUEST["p"] ) {
        echo "<li class='next'><a href='" .
            str_replace($pag, $amlp, $change) .
            "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    // echo "<li class='next'><a href='" .
    //     str_replace($pag, $lst, $change) .
    //     "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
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
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>
<script>
function showUser(str) {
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
                document.getElementById("s_name").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","gets_name.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>

  $(document).ready(function() {
    // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:1 },
            success: function(response) {
                displaySuggestions(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions(suggestions) {
        var suggestionList = $('#Filter1');
        suggestionList.empty();
        suggestionList.append(suggestions);
    }



        // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:9 },
            success: function(response) {
                displaySuggestions9(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions9(suggestions) {
        var suggestionList = $('#Filter9');
        suggestionList.empty(); 
        suggestionList.append(suggestions);
    }




        // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:10 },
            success: function(response) {
                displaySuggestions10(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions10(suggestions) {
        var suggestionList = $('#Filter10');
        suggestionList.empty(); 
        suggestionList.append(suggestions);
    }

});

</script>
