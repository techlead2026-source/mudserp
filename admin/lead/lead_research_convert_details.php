<!DOCTYPE html>
<?php

include_once('chklogin.php');
  
function getUserIP(){
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];  // If behind proxy
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$ip = getUserIP();

  
  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   


      if (isset($_GET['del'])) {
        # code...
        $query = "Delete from lead_research_convert where sno = '".$_GET['del']."' ";
                $rstrans = $conn->query($query);




        print'<script>alert ("Delete Successfully ");</script>'; 
        echo "<script>window.location.assign('lead_research_convert_details.php?id='".$_GET['id']."' ');</script>";

      }



      if (isset($_POST['submit'])) {


      if (isset($_POST['invester_first_name1'])) {


        $variable = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
        foreach ($variable as $key => $value) { 
          $invester_first_name = $_POST['invester_first_name'.$value];

          if (!empty($invester_first_name)) {


          $email = $_POST['email'.$value];
          $contact = $_POST['contact'.$value];
          $company_name = $_POST['company_name'.$value];
          $sno = $_POST['sno'.$value];



        $query = "Insert  lead_info SET 
        person_name = '".$invester_first_name."',
        email = '".$email."',
        contact = '".$contact."',
        lead_company = '".$company_name."',
        date = '".date('Y-m-d')."',
        last_update = '".date('Y-m-d')."',
        research_id = '".$sno."',
        assign_to = '".$_SESSION['user_id']."',
        lead_adder = '".$_SESSION['user_id']."',
        status = 'New Lead',
        company = '".$_SESSION['company']."'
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


    } 


    if (isset($_POST['remove'])) {
      # code...


        $variable = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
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
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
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
   $aaa="where company_id='".$_SESSION['company_id']."' ";
            
}

// print_r($aaa);
?>
  
</section>

    
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
        <!--- Pagination #END --->


           <div class="content-wrapper">
		<section class="content-header">
			<h1>Manage Lead Details </h1>
			<ul class="nav navbar-nav navbar-right">
				<li class="cus-btn"><a href="#" onclick="openMiniWindow(); return false;"><i class="fa fa-plus"></i></a></li>
				<li>
					<a class="dow-btn" href="download_lead_details_research.php?id=<?php echo $_GET['id']?>" >
						<i class="fa fa-download"></i>
					</a>
				</li>
			</ul>
		</section>
      
    




          <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
			  <div class="col-md-12 col-sm-12 col-xs-12">

			<span id="filter_add"></span>
		  </div>
		  </div>
		</div>
	  </section>

		  <p class="text-right">
   

      </p>

        <br>


        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Lead Details </h4>                      
                    </div>

                    <div class="caption pull-right">
                      <?php 
                     
$idd = trim($_GET['id'],'"');;

sleep(2);

// print_r($idd);

// $idd = '213514';

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://rosapp.mudserp.co.in/user/research/reserch_convert_lead_data.php?id=".$idd."&company_id=527&ip_add=".$ip."",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e'
  ),
));
                                     
$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response,true);

                      // $qrytransv2 = "SELECT * FROM lead_research_convert   where lead_id = '".$_GET['id']."' and company_id = '".$_SESSION['company_id']."'  ";
                      //               $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $i = 1;
                                                      // while ($row = mysql_fetch_assoc($rstransv2)) {
$valuation_result = 0;
                                    foreach ($response as $row) {
                                      # code... 

                                      $row = json_decode($row,true);
                                      
                                                          $qrytransv21 = "SELECT * FROM script_master_bouns_year where script_namee='".$row['company_name']."'  ";
    
                                $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                $row11 = mysql_fetch_assoc($rstransv21);
                                $valuation_result += $row['no_of_shares'] * $row11['last_pricee'];
                                                      }
                                                      echo " <b> (  Total Deal Size: ". $valuation_result. " )</b>";
                                                      ?>

                      </div>
                    
                    <?php
                    $qry_total="select * from lead_research_convert $aaa";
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
<!--end code for delete records ajax-->

                                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                          <div class="box-body">

                                <div class="table-scrollable" >
                                    <table id="example1" class="table table-hover">

                                      <thead>   

                                        <tr>
                                          <th width="1">Sno</th>
                                            <th>Company Name</th>
                                          <th>Investor First Name</th>
                                          <th>Second Share holder name</th>
                                          <th>Third Share holder name</th>
                                         <!--  <th>Investor Middle Name</th>
                                          <th>Investor Last Name</th> -->
                                          <th>Father/Husband First Name</th>
                                         <!--  <th>Father/Husband Middle Name</th>
                                          <th>Father/Husband Last Name</th> -->
                                          <th>Address</th>
                                          <th>Country</th>
                                          <th>State</th>
                                          <th>District</th>
                                          <th>Pin Code</th>
                                          <th>Folio Number</th>
                                          <th>DP Id-Client Id-Account Number</th>
                                          <th>Number of shares</th>
                                        <!--   <th>Status</th>
                                          <th>Mobile no</th>
                                          <th>Email id</th>
                                          <th>Purchase Date</th> -->
                                         <!--  <th>Split</th>
                                          <th>Current Share</th>
                                          <th>Script Code</th> -->
                                          <th>Live Share price</th>
                                          <th>Valuation</th>
                                          <th>Select IEPF</th>
                                          <th>Date of Transfer to IEPF</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>

                                  <?php   

                                  // $qrytransv2 = "SELECT * FROM lead_research_convert   where lead_id = '".$_GET['id']."' and company_id = '".$_SESSION['company_id']."'  ";
                                  //   $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $i = 1;
                                                      foreach ($response as $row) {

                                      $row = json_decode($row,true);


                                                          $user_id = $_SESSION['user_id'];
														 

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "MMPL" or $user_id == 'techteam2' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {
      # code...
        $contact = $row['contact'];
      
        $script_code = $row['script_code'];
    }else{

    $contact = $row['contact'];
    $contact = md5($contact);
    $script_code = $row['script_code'];                      
    $script_code = md5($script_code);

  }
    if ($user_id == "MMPL" or $user_id == 'techteam2' or $_SESSION['research'] == 'yes' and  $_SESSION['email_p'] == "yes" ) {
              $email = $row['email'];

    }else{
       $email = $row['email'];
    $email = md5($email);
    }

     if ($_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              $company_name = $row['company_name'];
    }else{
		$company_name = $row['company_name'];
		$company_name = md5($company_name);
    } 
	
	if ($user_id == "mmpl" or $user_id == "MMPL" or $user_id == 'techteam2') {
       $company_name = $row['company_name'];
    }


    if ($user_id == "MMPL" or $user_id == 'techteam2' or $_SESSION['research'] == 'yes' and  $_SESSION['lead_follio_encript'] == "yes" ) {
           $follio_no = $row['follio_no'];
    }else{
       $follio_no = $row['follio_no']; 
    // $follio_no = md5($follio_no);
    }


       $qrytransv21 = "SELECT * FROM script_master_bouns_year where script_namee='".$row['company_name']."'  ";
    
                                $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                $row11 = mysql_fetch_assoc($rstransv21);
                                $valuation_result = $row['no_of_shares'] * $row11['last_pricee'];

                                    ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><input readonly type="" name="company_name<?php echo $i; ?>" value="<?php echo $company_name; ?>" ></td>
                                    <td><input readonly type="" name="invester_first_name<?php echo $i; ?>" value="<?php echo $row['invester_first_name'] ?>" ></td>
									
                                    <td><input readonly type="" name="first_shareholder_name<?php echo $i; ?>" value="<?php echo $row['first_shareholder_name'] ?>" ></td>
                                    <td><input readonly type="" name="second_shareholder_name<?php echo $i; ?>" value="<?php echo $row['second_shareholder_name'] ?>" ></td>
									
									
                                   <!--  <td><input readonly type="" name="invester_middle_name<?php echo $i; ?>" value="<?php echo $row['invester_middle_name'] ?>" ></td>
                                    <td><input readonly type="" name="invester_last_name<?php echo $i; ?>" value="<?php echo $row['invester_last_name'] ?>" ></td> -->
                                    <td><input readonly type="" name="fh_first_name<?php echo $i; ?>" value="<?php echo $row['fh_first_name'] ?>" ></td>
                                   <!--  <td><input readonly type="" name="fh_middle_name<?php echo $i; ?>" value="<?php echo $row['fh_middle_name'] ?>" ></td>
                                    <td><input readonly type="" name="fh_last_name<?php echo $i; ?>" value="<?php echo $row['fh_last_name'] ?>" ></td> -->
                                    <td><input readonly type="" name="address<?php echo $i; ?>" value="<?php echo $row['address'] ?>" ></td>
                                    <td><input readonly type="" name="country<?php echo $i; ?>" value="<?php echo $row['country'] ?>" ></td>
                                    <td><input readonly type="" name="state<?php echo $i; ?>" value="<?php echo $row['state'] ?>" ></td>
                                    <td><input readonly type="" name="district<?php echo $i; ?>" value="<?php echo $row['district'] ?>" ></td>
                                    <td><input readonly type="" name="pin_code<?php echo $i; ?>" value="<?php echo $row['pin_code'] ?>" ></td>
                                    <td><input readonly type="" name="follio_no<?php echo $i; ?>" value="<?php echo $follio_no ?>" ></td>
                                    <td><input readonly type="" name="account_no<?php echo $i; ?>" value="<?php echo $row['account_no'] ?>" ></td>
                                    <td><input readonly type="" name="no_of_shares<?php echo $i; ?>" value="<?php echo $row['no_of_shares'] ?>" ></td>
                                   <!--  <td><input readonly type="" name="status<?php echo $i; ?>" value="<?php echo $row['status'] ?>" ></td>
                                    <td><input readonly type="" name="contact<?php echo $i; ?>" value="<?php echo $contact ?>" ></td>
                                    <td><input readonly type="" name="email<?php echo $i; ?>" value="<?php echo $email ?>" ></td>
                                    <td><input readonly type="" name="purchase_date<?php echo $i; ?>" value="<?php echo $row['purchase_date'] ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $row['split'] ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $row['cruent_share'] ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $script_code ?>" ></td> -->
                                    <td><input readonly type="" name="live_share_price<?php echo $i; ?>" value="<?php echo $row11['last_pricee'] ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $valuation_result ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $row['ief_type'] ?>" ></td>
                                    <td><input readonly type="" name="<?php echo $i; ?>" value="<?php echo $row['date_of_transfer_ief'] ?>" ></td>
                                    <td><a href="lead_research_convert_details.php?id=<?php echo $_GET['id']; ?>&del=<?php echo $row['sno']; ?>"><button class="btn btn-warning">  Delete </a></button></td>

                                  </tr>


                                <?php
                                $i++;

                                 }  ?>
                                </tbody>

                              </table>


                                                                                              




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
<script>
function openMiniWindow() {
    window.open(
        "https://rosapp.mudserp.co.in/admin/research/add_script.php?p=1&user_id=<?=$_SESSION['user_id']?>&lead_id=<?= $_GET['id']?>",   // URL to open
        "popupWindow",    // window name
        "width=1200,height=600,scrollbars=yes,resizable=yes"
    );
}
</script>
  
                           