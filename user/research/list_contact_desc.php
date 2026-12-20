<!DOCTYPE html>
<?php

include_once('chklogin.php');
  
  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   





      if (isset($_POST['submit'])) {



        $lead_add = 0;
        // $variable = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30);
        // foreach ($variable as $key => $value) {
                foreach ($_POST['check_list'] as $value) {

                  
          // $sno = $_POST['sno'.$value];

           $qrytransv2 = "SELECT * FROM research_contact_details where sno = '".$value."' and  add_to_cart = 'Yes' and cart_updated_by= '".$_SESSION['user_id']."'  and company_id = '".$_SESSION['company_id']."'  ";
                                    $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $row = mysql_fetch_assoc($rstransv2);

                                    // print_r($row);
                                    // die;

          $invester_first_name = $_POST['invester_first_name'.$value];
                    $ad_to_cart = $_POST['ad_to_cart'.$value];
                    
          // if ($ad_to_cart == "on") {

                        if ($lead_add == 0) {


                           $data = array(
                                            'person_name'=>$row['invester_first_name'] ,
                                            'email'=> $row['email'],
                                            'contact'=> $row['contact'],
                                            'lead_company'=> $row['company_name'],
                                            'research_id'=> $sno,
                                            'assign_to'=> $_SESSION['user_id'],
                                            'lead_adder'=> $_SESSION['user_id'],
                                            'company'=> $_SESSION['company']
                                          );
                                          $curl = curl_init();
                                          curl_setopt_array($curl, array(
                                            CURLOPT_URL => 'http://ros.mudserp.co.in/admin/lead/research_lead_api.php',
                                            CURLOPT_RETURNTRANSFER => true,
                                            CURLOPT_ENCODING => '',
                                            CURLOPT_MAXREDIRS => 10,
                                            CURLOPT_TIMEOUT => 0,
                                            CURLOPT_FOLLOWLOCATION => true,
                                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                            CURLOPT_CUSTOMREQUEST => 'POST',
                                            CURLOPT_POSTFIELDS => ($data),
                                          ));
                                          $response = curl_exec($curl);
                                          curl_close($curl);
                                          $last_id =  $response;

                            $query = "Insert  lead_info SET 
        person_name = '".$row['invester_first_name']."',
        email = '".$_POST['email_lead']."',
        contact = '".$_POST['mobile_number']."',
        lead_company = '".$row['company_name']."',
        date = '".date('Y-m-d')."',
        last_update = '".date('Y-m-d H:i:s')."',
        research_id = '".$value."',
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

              $email = $row['email'];
              $contact = $row['contact'];
              $company_name = $row['company_name'];
              $sno = $row['sno'];
              $date_of_transfer_ief = $row['date_of_transfer_ief'];
              $ief_type = $row['ief_type'];
              $iepf = $row['iepf'];
              $valuation = $row['valuation'];
              $live_share_price = $row['live_share_price'];
              $script_code = $row['script_code'];
              $cruent_share = $row['cruent_share'];
              $split = $row['split'];
              $purchase_date = $row['purchase_date'];
              $email = $row['email'];
              $contact = $row['contact'];
              $status = $row['status'];
              $no_of_shares = $row['no_of_shares'];
              $account_no = $row['account_no'];
              $follio_no = $row['follio_no'];
              $pin_code = $row['pin_code'];
              $district = $row['district'];
              $state = $row['state'];
              $country = $row['country'];
              $address = $row['address'];
              $fh_last_name = $row['fh_last_name'];
              $fh_middle_name = $row['fh_middle_name'];
              $fh_first_name = $row['fh_first_name'];
              $invester_last_name = $row['invester_last_name'];
              $invester_middle_name = $row['invester_middle_name'];
              $invester_first_name = $row['invester_first_name'];
              // $company_name = $row['company_name'];
           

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
                    add_to_cart = 'Lead_convert',
                    found_or_not = 'lead_convert'
                    where sno  = '".$sno."'
                     ";
                    $rstrans = $conn->query($query);



          // }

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
 

if(isset($_GET['search'])){
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';
    if($_GET['level']){
      $ad="level='".$_GET['level']."' and ";  
    }

    if($_GET['status']){
         $ad="status='".$_GET['status']."' and "; 
    }
    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'  ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {

    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}

// print_r($aaa);
?>
  
</section>

        <?php 
      if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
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
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
        <!--- Pagination #END --->
        <section class="content-header">

             <h1>Contact Distribution</h1>
          


        </section> <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                                      <div class="col-md-12 col-sm-12 col-xs-12">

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
                      <h4 class="box-title">Contact Distribution </h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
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

<!--end code for delete records ajax-->

                                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                          <div class="box-body">

                                <div class="table-scrollable" >
                                    <table id="example1" class="table table-hover">
                                                                        <form method="POST" action="list_contact_cart.php">

                                      <thead>   

                                        <tr>
                                          <th width="1">Check<input type="checkbox" value="checkall" id="setall"></th>
                                            <th>Company Name</th>
                                          <th >Investor First Name</th>
                                          <th hidden="">Investor Middle Name</th>
                                          <th hidden="">Investor Last Name</th>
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
                                       <script>
                                function fou(valu,id){
                                  //     d = document.getElementById("found_or_not").value;

                                  // var valu = $("#found_or_not").val();
                                  // console.log(valu);
                                  $.ajax({
                                                                  url: "update_found_or_not.php",
                                                                  type: "POST",
                                                                  data: {
                                                                    sno : id,status:valu
                                                                      },
                                                                        success: function(){   
                                                                    alert("Successfully Remove !");
                                                                    // location.reload();

                                                              }
                                                                })
                                }
                              </script>


  <?php 

                                    if ($_GET['p']) {
                                    $k = $_GET['p'] -1;
                                    $s = $k * 15;
                                  }
                                   // $qrytransv2 = "SELECT * FROM research_contact_details where  add_to_cart = 'Yes' and cart_updated_by= '".$_SESSION['user_id']."'  and company_id = '".$_SESSION['company_id']."' limit 1,10 ";

                                    $qrytransv2 = "SELECT * FROM research_contact_details where company_id='".$_SESSION['company_id']."' and assign_to   = '".$_SESSION['user_id']."'   ";
                                   
                                    $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $i = 1;
                                                      while ($row = mysql_fetch_assoc($rstransv2)) {

                                                          $user_id = $_SESSION['user_id'];

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {
      # code...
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
    $company_name = md5($company_name);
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
                                $valuation_result = $row['no_of_shares'] * $row11['last_pricee'];
                                    ?>
                                  <tr>
                                      <!-- <input type="hidden" name="sno<?php echo $i; ?>" value="<?php echo $row['sno']; ?>"> -->
                                    <td><input type="checkbox" id="check_list" name="check_list[]" value="<?php echo $row['sno'] ?>"  ></td>
                                    <td> <?php echo $company_name; ?> </td>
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
                                 
                                    <td><?php echo $row11['last_pricee'] ?> </td>
                                    <td><?php echo $valuation_result ?> </td>
                                    <td><?php echo $row['ief_type'] ?> </td>
                                    <td><?php echo $row['date_of_transfer_ief'] ?> </td>
                                    <td><select style="width: 150px;" class="form-control" id="found_or_not" onchange="fou(this.value,<?php echo $row['sno'] ?>)">
                                      <option value="">Select option</option>
                                      <?php if($row['found_or_not'] != ''){

                                        ?>
                                      <option selected value="<?php echo $row['found_or_not']?>"><?php echo $row['found_or_not']?></option>

                                    <?php } ?>

                                      <option value="not_found">Not found</option>
                                      <option value="lead_convert">Lead Convert</option>
                                      <option value="lead_generate">Lead Genrate</option>
                                      <option value="alerady">Already Done Earlier</option>
                                      <option value="repeat_data">Repeat Data</option>
                                    </select> </td>
                                  </tr>



                                <?php
                                $i++;

                                 }  ?>
                                </tbody>

                              </table>


                         
                              <div class="row">
                                <div class="col-md-2">
                                  
                              <input type="text" name="mobile_number" placeholder="Mobile" class="form-control" style="width: 200px;">
                                </div>
                                <div class="col-md-2">
                                                            <input type="text" name="email_lead" placeholder="Email" class="form-control" style="width: 200px;">
                                  </div>

                                  <div class="col-md-1">  
                                                                                                <button name="submit" class="btn btn-primary">Genrate Lead</button>

                                    
                                  </div>


                                  <div class="col-md-1">
                                                                                                <button name="remove" class="btn btn-danger">Remove Cart</button>
                                                                                  
                                  </div>

                                </div>

                                  </form>



                              <script>
                              function ad_to_cart(sno){
                                                              // $.ajax({
                                                              //     url: "contacts_add_to_cart_ajax.php",
                                                              //     type: "POST",
                                                              //     data: {
                                                              //       sno : sno,
                                                              //       f : 1,
                                                              //         },
                                                              //           success: function(){   
                                                              //       alert("Successfully Remove !");
                                                              //       // location.reload();

                                                              // }
                                                              //   })



                              }
                              </script>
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

$(document).ready(function(){

  console.log("okkk")
})  
</script>                                            