<?php


include_once('chklogin.php');


if ($val==1)
    {

    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
 
   if (isset($_POST['update_customer'])){

  $variable = array(1,2,3,4,5);

  // print_r($_POST);

  // die;

  foreach ($variable as $key => $value) {

// print_r($_POST);


    $ticket_id = "inv_particulars".$value;
    $ticket_id = $_POST[$ticket_id];


    if (!empty($ticket_id)) {
    

     $CERTIFICATE_no1 = "CERTIFICATE_no1".$value;
    $CERTIFICATE_no1 = $_POST[$CERTIFICATE_no1];

     $CERTIFICATE_no2 = "CERTIFICATE_no2".$value;
    $CERTIFICATE_no2 = $_POST[$CERTIFICATE_no2];


     $CERTIFICATE_no3 = "CERTIFICATE_no3".$value;
    $CERTIFICATE_no3 = $_POST[$CERTIFICATE_no3];


     $CERTIFICATE_no4 = "CERTIFICATE_no4".$value;
    $CERTIFICATE_no4 = $_POST[$CERTIFICATE_no4];


     $CERTIFICATE_no5 = "CERTIFICATE_no5".$value;
    $CERTIFICATE_no5 = $_POST[$CERTIFICATE_no5];


     $DISTINCTIVE_NO_FROM1 = "DISTINCTIVE_NO_FROM1".$value;
    $DISTINCTIVE_NO_FROM1 = $_POST[$DISTINCTIVE_NO_FROM1];


     $DISTINCTIVE_NO_FROM2 = "DISTINCTIVE_NO_FROM2".$value;
    $DISTINCTIVE_NO_FROM2 = $_POST[$DISTINCTIVE_NO_FROM2];

     $DISTINCTIVE_NO_FROM3 = "DISTINCTIVE_NO_FROM3".$value;
    $DISTINCTIVE_NO_FROM3 = $_POST[$DISTINCTIVE_NO_FROM3];

     $DISTINCTIVE_NO_FROM4 = "DISTINCTIVE_NO_FROM4".$value;
    $DISTINCTIVE_NO_FROM4 = $_POST[$DISTINCTIVE_NO_FROM4];

     $DISTINCTIVE_NO_FROM5 = "DISTINCTIVE_NO_FROM5".$value;
    $DISTINCTIVE_NO_FROM5 = $_POST[$DISTINCTIVE_NO_FROM5];

     $DISTINCTIVE_no_to1 = "DISTINCTIVE_no_to1".$value;
    $DISTINCTIVE_no_to1 = $_POST[$DISTINCTIVE_no_to1];

     $DISTINCTIVE_no_to2 = "DISTINCTIVE_no_to2".$value;
    $DISTINCTIVE_no_to2 = $_POST[$DISTINCTIVE_no_to2];

     $DISTINCTIVE_no_to3 = "DISTINCTIVE_no_to3".$value;
    $DISTINCTIVE_no_to3 = $_POST[$DISTINCTIVE_no_to3];

     $DISTINCTIVE_no_to4 = "DISTINCTIVE_no_to4".$value;
    $DISTINCTIVE_no_to4 = $_POST[$DISTINCTIVE_no_to4];

     $DISTINCTIVE_no_to5 = "DISTINCTIVE_no_to5".$value;
    $DISTINCTIVE_no_to5 = $_POST[$DISTINCTIVE_no_to5];

    $SHARES_COVERED_UNDER_CERTIFICATE_no1 = "SHARES_COVERED_UNDER_CERTIFICATE_no1".$value;
    $SHARES_COVERED_UNDER_CERTIFICATE_no1 = $_POST[$SHARES_COVERED_UNDER_CERTIFICATE_no1];



    $SHARES_COVERED_UNDER_CERTIFICATE_no2 = "SHARES_COVERED_UNDER_CERTIFICATE_no2".$value;
    $SHARES_COVERED_UNDER_CERTIFICATE_no2 = $_POST[$SHARES_COVERED_UNDER_CERTIFICATE_no2];


    $SHARES_COVERED_UNDER_CERTIFICATE_no3 = "SHARES_COVERED_UNDER_CERTIFICATE_no3".$value;
    $SHARES_COVERED_UNDER_CERTIFICATE_no3 = $_POST[$SHARES_COVERED_UNDER_CERTIFICATE_no3];


    $SHARES_COVERED_UNDER_CERTIFICATE_no4 = "SHARES_COVERED_UNDER_CERTIFICATE_no4".$value;
    $SHARES_COVERED_UNDER_CERTIFICATE_no4 = $_POST[$SHARES_COVERED_UNDER_CERTIFICATE_no4];


    $SHARES_COVERED_UNDER_CERTIFICATE_no5 = "SHARES_COVERED_UNDER_CERTIFICATE_no5".$value;
    $SHARES_COVERED_UNDER_CERTIFICATE_no5 = $_POST[$SHARES_COVERED_UNDER_CERTIFICATE_no5];


    $RTA_REFERENCE_DATE = "RTA_REFERENCE_DATE".$value;
    $RTA_REFERENCE_DATE = $_POST[$RTA_REFERENCE_DATE];


    $ST_LEGAL_HEIR = "1ST_LEGAL_HEIR".$value;
    $ST_LEGAL_HEIR = $_POST[$ST_LEGAL_HEIR];


    $nd_LEGAL_HEIR = "2nd_LEGAL_HEIR".$value;
    $nd_LEGAL_HEIR = $_POST[$nd_LEGAL_HEIR];


    $rd_LEGAL_HEIR = "3rd_LEGAL_HEIR".$value;
    $rd_LEGAL_HEIR = $_POST[$rd_LEGAL_HEIR];


    $th_LEGAL_HEIR = "4th_LEGAL_HEIR".$value;
    $th_LEGAL_HEIR = $_POST[$th_LEGAL_HEIR];
	
    $fifth_LEGAL_HEIR = "5th_LEGAL_HEIR".$value;
    $fifth_LEGAL_HEIR = $_POST[$fifth_LEGAL_HEIR];
	
    $sixth_LEGAL_HEIR = "6th_LEGAL_HEIR".$value;
    $sixth_LEGAL_HEIR = $_POST[$sixth_LEGAL_HEIR];


    $age_of_1st_legal_hair = "age_of_1st_legal_hair".$value;
    $age_of_1st_legal_hair = $_POST[$age_of_1st_legal_hair];


    $age_of_2nd_legal_hair = "age_of_2nd_legal_hair".$value;
    $age_of_2nd_legal_hair = $_POST[$age_of_2nd_legal_hair];


    $age_of_3rd_legal_hair = "age_of_3rd_legal_hair".$value;
    $age_of_3rd_legal_hair = $_POST[$age_of_3rd_legal_hair];


    $age_of_4th_legal_hair = "age_of_4th_legal_hair".$value;
    $age_of_4th_legal_hair = $_POST[$age_of_4th_legal_hair];


    $age_of_5th_legal_hair = "age_of_5th_legal_hair".$value;
    $age_of_5th_legal_hair = $_POST[$age_of_5th_legal_hair];


    $age_of_6th_legal_hair = "age_of_6th_legal_hair".$value;
    $age_of_6th_legal_hair = $_POST[$age_of_6th_legal_hair];


    $relation_with_deceased_of_heir_1 = "relation_with_deceased_of_heir_1".$value;
    $relation_with_deceased_of_heir_1 = $_POST[$relation_with_deceased_of_heir_1];


      $relation_with_deceased_of_heir_2 = "relation_with_deceased_of_heir_2".$value;
    $relation_with_deceased_of_heir_2 = $_POST[$relation_with_deceased_of_heir_2];


      $relation_with_deceased_of_heir_3 = "relation_with_deceased_of_heir_3".$value;
    $relation_with_deceased_of_heir_3 = $_POST[$relation_with_deceased_of_heir_3];


      $relation_with_deceased_of_heir_4 = "relation_with_deceased_of_heir_4".$value;
    $relation_with_deceased_of_heir_4 = $_POST[$relation_with_deceased_of_heir_4];

      $relation_with_deceased_of_heir_5 = "relation_with_deceased_of_heir_5".$value;
    $relation_with_deceased_of_heir_5 = $_POST[$relation_with_deceased_of_heir_5];

      $relation_with_deceased_of_heir_6 = "relation_with_deceased_of_heir_6".$value;
    $relation_with_deceased_of_heir_6 = $_POST[$relation_with_deceased_of_heir_6];


    $address_of_legal_heir1 = "address_of_legal_heir1".$value;
    $address_of_legal_heir1 = $_POST[$address_of_legal_heir1];

    $address_of_legal_heir2 = "address_of_legal_heir2".$value;
    $address_of_legal_heir2 = $_POST[$address_of_legal_heir2];

    $address_of_legal_heir3 = "address_of_legal_heir3".$value;
    $address_of_legal_heir3 = $_POST[$address_of_legal_heir3];


    $address_of_legal_heir4 = "address_of_legal_heir4".$value;
    $address_of_legal_heir4 = $_POST[$address_of_legal_heir4];
 
    $address_of_legal_heir5 = "address_of_legal_heir5".$value;
    $address_of_legal_heir5 = $_POST[$address_of_legal_heir5];

    $address_of_legal_heir4 = "address_of_legal_heir4".$value;
    $address_of_legal_heir4 = $_POST[$address_of_legal_heir4];



    $st_date_of_death = "1st_date_of_death".$value;
    $st_date_of_death = $_POST[$st_date_of_death];



    $nd_date_of_death = "2nd_date_of_death".$value;
    $nd_date_of_death = $_POST[$nd_date_of_death];



    $st_place_of_death = "1st_place_of_death".$value;
    $st_place_of_death = $_POST[$st_place_of_death];




    $nd_place_of_death = "2nd_place_of_death".$value;
    $nd_place_of_death = $_POST[$nd_place_of_death];




    $UNPAID_DIVIDEND = "UNPAID_DIVIDEND".$value;
    $UNPAID_DIVIDEND = $_POST[$UNPAID_DIVIDEND];




    $IEPF_DIVIDEND = "IEPF_DIVIDEND".$value;
    $IEPF_DIVIDEND = $_POST[$IEPF_DIVIDEND];

        $no_of_shares_transfer_to_iepf = "no_of_shares_transfer_to_iepf".$value;
    $no_of_shares_transfer_to_iepf = $_POST[$no_of_shares_transfer_to_iepf];


        $no_of_shares_lost = "no_of_shares_lost".$value;
    $no_of_shares_lost = $_POST[$no_of_shares_lost];


    $FINANCIAL_YEARS_FOR_IEPF = "FINANCIAL_YEARS_FOR_IEPF".$value;
    $FINANCIAL_YEARS_FOR_IEPF = $_POST[$FINANCIAL_YEARS_FOR_IEPF];







  





 $query1="UPDATE  letter_stage2 set ". "CERTIFICATE_no1='".mysql_real_escape_string($CERTIFICATE_no1)."',
                   ". "ticket_id='".mysql_real_escape_string($ticket_id)."',
                   ". "CERTIFICATE_no1='".mysql_real_escape_string($CERTIFICATE_no1)."',
                   ". "CERTIFICATE_no2='".mysql_real_escape_string($CERTIFICATE_no2)."',
                   ". "CERTIFICATE_no3='".mysql_real_escape_string($CERTIFICATE_no3)."',
                   ". "CERTIFICATE_no4='".mysql_real_escape_string($CERTIFICATE_no4)."',
                    ". "CERTIFICATE_no5='".mysql_real_escape_string($CERTIFICATE_no5)."',
                   ". "DISTINCTIVE_NO_FROM1='".mysql_real_escape_string($DISTINCTIVE_NO_FROM1)."',
                   ". "DISTINCTIVE_NO_FROM2='".mysql_real_escape_string($DISTINCTIVE_NO_FROM2)."',
                   ". "DISTINCTIVE_NO_FROM3='".mysql_real_escape_string($DISTINCTIVE_NO_FROM3)."',
                   ". "DISTINCTIVE_NO_FROM4='".mysql_real_escape_string($DISTINCTIVE_NO_FROM4)."',

                   ". "DISTINCTIVE_NO_FROM5='".mysql_real_escape_string($DISTINCTIVE_NO_FROM5)."',
                   ". "DISTINCTIVE_no_to1='".mysql_real_escape_string($DISTINCTIVE_no_to1)."',
                   ". "DISTINCTIVE_no_to2='".mysql_real_escape_string($DISTINCTIVE_no_to2)."',
                   ". "DISTINCTIVE_no_to3='".mysql_real_escape_string($DISTINCTIVE_no_to3)."',
                   ". "DISTINCTIVE_no_to4 ='".mysql_real_escape_string($DISTINCTIVE_no_to4  )."',
                   ". "DISTINCTIVE_no_to5='".mysql_real_escape_string($DISTINCTIVE_no_to5)."',
                   ". "SHARES_COVERED_UNDER_CERTIFICATE_no1='".mysql_real_escape_string($SHARES_COVERED_UNDER_CERTIFICATE_no1)."',
                   ". "SHARES_COVERED_UNDER_CERTIFICATE_no2='".mysql_real_escape_string($SHARES_COVERED_UNDER_CERTIFICATE_no2)."',
                   ". "SHARES_COVERED_UNDER_CERTIFICATE_no3='".mysql_real_escape_string($SHARES_COVERED_UNDER_CERTIFICATE_no3)."',
                   ". "SHARES_COVERED_UNDER_CERTIFICATE_no4='".mysql_real_escape_string($SHARES_COVERED_UNDER_CERTIFICATE_no4)."',
                   ". "SHARES_COVERED_UNDER_CERTIFICATE_no5='".mysql_real_escape_string($SHARES_COVERED_UNDER_CERTIFICATE_no5)."',
                   ". "RTA_REFERENCE_DATE='".mysql_real_escape_string($RTA_REFERENCE_DATE)."',
                   ". "1ST_LEGAL_HEIR='".mysql_real_escape_string($ST_LEGAL_HEIR)."',
                   ". "2nd_LEGAL_HEIR='".mysql_real_escape_string($nd_LEGAL_HEIR)."',
                   ". "3rd_LEGAL_HEIR='".mysql_real_escape_string($rd_LEGAL_HEIR)."',
                   ". "4th_LEGAL_HEIR='".mysql_real_escape_string($th_LEGAL_HEIR)."',
                   ". "5th_LEGAL_HEIR='".mysql_real_escape_string($fifth_LEGAL_HEIR)."',
                   ". "6th_LEGAL_HEIR='".mysql_real_escape_string($sixth_LEGAL_HEIR)."',
                   ". "age_of_1st_legal_hair='".mysql_real_escape_string($age_of_1st_legal_hair)."',
                   ". "age_of_2nd_legal_hair='".mysql_real_escape_string($age_of_2nd_legal_hair)."',
                   ". "age_of_3rd_legal_hair='".mysql_real_escape_string($age_of_3rd_legal_hair)."',
                   ". "age_of_4th_legal_hair='".mysql_real_escape_string($age_of_4th_legal_hair)."',
                   ". "age_of_5th_legal_hair='".mysql_real_escape_string($age_of_5th_legal_hair)."',
                   ". "age_of_6th_legal_hair='".mysql_real_escape_string($age_of_6th_legal_hair)."',
                   ". "relation_with_deceased_of_heir_1='".mysql_real_escape_string($relation_with_deceased_of_heir_1)."',
                   ". "relation_with_deceased_of_heir_2='".mysql_real_escape_string($relation_with_deceased_of_heir_2)."',
                   ". "relation_with_deceased_of_heir_3='".mysql_real_escape_string($relation_with_deceased_of_heir_3)."',
                   ". "relation_with_deceased_of_heir_4='".mysql_real_escape_string($relation_with_deceased_of_heir_4)."',
                   ". "relation_with_deceased_of_heir_5='".mysql_real_escape_string($relation_with_deceased_of_heir_5)."',
                   ". "relation_with_deceased_of_heir_6='".mysql_real_escape_string($relation_with_deceased_of_heir_6)."',
                   ". "address_of_legal_heir1='".mysql_real_escape_string($address_of_legal_heir1)."',
                   ". "address_of_legal_heir2='".mysql_real_escape_string($address_of_legal_heir2)."',
                   ". "address_of_legal_heir3='".mysql_real_escape_string($address_of_legal_heir3)."',
                   ". "address_of_legal_heir4='".mysql_real_escape_string($address_of_legal_heir4)."',
                   ". "address_of_legal_heir5='".mysql_real_escape_string($address_of_legal_heir5)."',
                   ". "address_of_legal_heir6='".mysql_real_escape_string($address_of_legal_heir6)."',
                   ". "1st_date_of_death='".mysql_real_escape_string($st_date_of_death)."',
                   ". "2nd_date_of_death='".mysql_real_escape_string($nd_date_of_death)."',
                   ". "1st_place_of_death='".mysql_real_escape_string($st_place_of_death)."',
                   ". "2nd_place_of_death='".mysql_real_escape_string($nd_place_of_death)."',
                   ". "UNPAID_DIVIDEND='".mysql_real_escape_string($UNPAID_DIVIDEND)."',
                   ". "IEPF_DIVIDEND='".mysql_real_escape_string($IEPF_DIVIDEND)."',
                   ". "no_of_shares_transfer_to_iepf='".mysql_real_escape_string($no_of_shares_transfer_to_iepf)."',
                   ". "no_of_shares_lost='".mysql_real_escape_string($no_of_shares_lost)."',
                   ". "FINANCIAL_YEARS_FOR_IEPF='".mysql_real_escape_string($FINANCIAL_YEARS_FOR_IEPF)."' where ticket_id='".$ticket_id."'  ";

                 
          $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        

        // die;
        }
}
// print_r($query1);

// die;
visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
    print'<script>alert ("Data Save  Successfully");</script>'; 
$xyz =  "letter_master_stage3.php?p=".$_REQUEST['p'];
//echo $xyz;
 echo "<script language=javascript>window.location = '$xyz'</script>";  
      
        
} 


 
      


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="container-fluid"> 
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="customers.php?p=1"><i class="fa fa-user"></i>Service Desk</a></li>
            <li class="active">Stage 3 - Add Letter Details</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Stage 3 - Add Letter Details</h1>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                    <!--add user contact form starts here-->
                    
    <!--  **************************************** ADD USER FORM***************************************************************** -->
 <?php
 
    $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }


      $qry_department="select ticket_id  from letter_stage2  order by ticket_id";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department1 = mysqli_fetch_array($rs_department))
      {

        $qrytrans="select * from support_tktdetails where tkt_id = '".$row_department1['ticket_id']."'";

          $rs_name = mysqli_query($conn, $qrytrans);
            $row_department = mysqli_fetch_array($rs_name);

              if ($row_department['sub_ticket']) {
                            if ($row_department['sub_ticket'] == ' A') {
                                  $tkt_id = $row_department['tkt_id'].$row_department['sub_ticket'];
                            }else{

                             $tkt_id = $row_department['sub_ticket'];

                            }
            }else{
               $tkt_id = $row_department['tkt_id'];
            }

          $department.='<option value="'.$row_department['tkt_id'].'">'.$tkt_id.'</option>';
        }

        // print_r($department);


        // die;




      



                                         ?>
<script>
 
$(document).ready(function () {

  // $(".percentage11").hide();
  // $(".fixed_percent_cal").hide();
   var counter = 0;
   $("#addrow").on("click", function () { 

    var counter = $('#addedRows tr').length - 2;
  sNo = counter+1 ;


  var newRow = $("<tr>");
    var cols = "";
  var rtax= "'tax'";  var rquan= "'quantity'";  var rrate= "'rate'";  var rdis= "'discount'";
  var tttt= "tax";
  cols +='<td ><b>' + sNo +'</b></td>';

  cols +='<td > <Select    data-id="number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '"   placeholder="TICKET ID  " style="width:160px;" class="form-control select2" >  <option value="">Select Ticket ID</option><?php echo $department; ?>
                  </select></td>';

  cols +='<td><b><input name="CERTIFICATE_no1'+ sNo +'" id="CERTIFICATE_no1'+ sNo +'" class="form-control" placeholder="CERTIFICATE_no1" required style="width:160px;" > </b></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="CERTIFICATE_no2'+ sNo +'" type="text"  name="CERTIFICATE_no2' + sNo + '"  style="width:60px;" placeholder="CERTIFICATE_no2 " /></b></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="CERTIFICATE_no3'+ sNo +'" type="text"   name="CERTIFICATE_no3' + sNo + '" style="width:70px;" placeholder="CERTIFICATE_no3 " /></b></td>';

   cols +='<td ><b><input class="order_list no-border-radius" id="CERTIFICATE_no4'+ sNo +'" type="text"  name="CERTIFICATE_no4' + sNo + '"  style="width:60px;" placeholder="CERTIFICATE_no4 " /></b></td>';

    cols +='<td ><b><input class="order_list no-border-radius" id="CERTIFICATE_no5'+ sNo +'" type="text"   min="0" step=".001"  name="CERTIFICATE_no5' + sNo + '" style="width:60px;" placeholder="CERTIFICATE_no5 "/></b></td>';

  cols +='<td ><b> <input class="a_dataaa order_list no-border-radius"  id="DISTINCTIVE_NO_FROM1'+sNo+'"   name="DISTINCTIVE_NO_FROM1'+sNo+'" placeholder="DISTINCTIVE_NO_FROM1"></b></td>';

  cols += '<td class="per'+sNo+'"><input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_NO_FROM2'+sNo+'"  name="DISTINCTIVE_NO_FROM2'+sNo+'" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM2"/></td>';

  cols += '<td class="fixed_percent'+sNo+'"><input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_NO_FROM3'+sNo+'" name="DISTINCTIVE_NO_FROM3'+sNo+'" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM3" /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_NO_FROM4'+ sNo +'" type="text"   placeholder="DISTINCTIVE_NO_FROM4" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_NO_FROM4' + sNo + '"   /></td>';
    
  // cols +='<td ><b><input class="order_list no-border-radius" id="inv_total'+ sNo +'" type="hidden"   placeholder="Advance" min="0"style="position:relative;width:90px;" step=".001"  name="inv_total' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" data-toggle="tooltip" title="Milestone Date" id="DISTINCTIVE_NO_FROM5'+ sNo +'"  type="text"   placeholder="DISTINCTIVE_NO_FROM5" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_NO_FROM5' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_no_to1'+ sNo +'" type="text"   placeholder="DISTINCTIVE_no_to1" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_no_to1' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_no_to2'+ sNo +'" type="text"   placeholder="DISTINCTIVE_no_to2" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_no_to2' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_no_to3'+ sNo +'" type="text"   placeholder="DISTINCTIVE_no_to3" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_no_to3' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_no_to4'+ sNo +'" type="text"   placeholder="DISTINCTIVE_no_to4" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_no_to4' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="DISTINCTIVE_no_to5'+ sNo +'" type="text"   placeholder="DISTINCTIVE_no_to5" min="0"style="position:relative;width:90px;" step=".001"  name="DISTINCTIVE_no_to5' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="SHARES_COVERED_UNDER_CERTIFICATE_no1'+ sNo +'" type="text"   placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no1" min="0"style="position:relative;width:90px;" step=".001"  name="SHARES_COVERED_UNDER_CERTIFICATE_no1' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="SHARES_COVERED_UNDER_CERTIFICATE_no2 '+ sNo +'" type="text"   placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no2 " min="0"style="position:relative;width:90px;" step=".001"  name="SHARES_COVERED_UNDER_CERTIFICATE_no2 ' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="SHARES_COVERED_UNDER_CERTIFICATE_no3'+ sNo +'" type="text"   placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no3" min="0"style="position:relative;width:90px;" step=".001"  name="SHARES_COVERED_UNDER_CERTIFICATE_no3' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="SHARES_COVERED_UNDER_CERTIFICATE_no4'+ sNo +'" type="text"   placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no4" min="0"style="position:relative;width:90px;" step=".001"  name="SHARES_COVERED_UNDER_CERTIFICATE_no4' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="SHARES_COVERED_UNDER_CERTIFICATE_no5'+ sNo +'" type="text"   placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no5" min="0"style="position:relative;width:90px;" step=".001"  name="SHARES_COVERED_UNDER_CERTIFICATE_no5' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="RTA_REFERENCE_DATE'+ sNo +'" type="date"   placeholder="RTA_REFERENCE_DATE" min="0"style="position:relative;width:90px;" step=".001"  name="RTA_REFERENCE_DATE' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="1ST_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="1ST_LEGAL_HEIR" min="0"style="position:relative;width:90px;" step=".001"  name="1ST_LEGAL_HEIR' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="2nd_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="2nd_LEGAL_HEIR" min="0"style="position:relative;width:90px;" step=".001"  name="2nd_LEGAL_HEIR' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="3rd_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="3rd_LEGAL_HEIR " min="0"style="position:relative;width:90px;" step=".001"  name="3rd_LEGAL_HEIR' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="4th_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="4th_LEGAL_HEIR" min="0"style="position:relative;width:90px;" step=".001"  name="4th_LEGAL_HEIR' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="5th_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="5th_LEGAL_HEIR" min="0"style="position:relative;width:90px;" step=".001"  name="5th_LEGAL_HEIR' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="6th_LEGAL_HEIR'+ sNo +'" type="text"   placeholder="6th_LEGAL_HEIR" min="0"style="position:relative;width:90px;" step=".001"  name="6th_LEGAL_HEIR' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_1st_legal_hair'+ sNo +'" type="text"   placeholder="age_of_1st_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_1st_legal_hair' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_2nd_legal_hair'+ sNo +'" type="text"   placeholder="age_of_2nd_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_2nd_legal_hair' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_3rd_legal_hair'+ sNo +'" type="text"   placeholder="age_of_3rd_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_3rd_legal_hair' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_4th_legal_hair'+ sNo +'" type="text"   placeholder="age_of_4th_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_4th_legal_hair' + sNo + '"   /></td>';
  
  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_5th_legal_hair'+ sNo +'" type="text"   placeholder="age_of_5th_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_5th_legal_hair' + sNo + '"   /></td>';
  
  cols +='<td ><b><input class="order_list no-border-radius" id="age_of_6th_legal_hair'+ sNo +'" type="text"   placeholder="age_of_6th_legal_hair" min="0"style="position:relative;width:90px;" step=".001"  name="age_of_6th_legal_hair' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_1'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_1" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_1' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_2'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_2" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_2' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_3'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_3" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_3' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_4'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_4" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_4' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_5'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_5" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_5' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="relation_with_deceased_of_heir_6'+ sNo +'" type="text"   placeholder="relation_with_deceased_of_heir_6" min="0"style="position:relative;width:90px;" step=".001"  name="relation_with_deceased_of_heir_6' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir1'+ sNo +'" type="text"   placeholder="address_of_legal_heir1" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir1' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir2'+ sNo +'" type="text"   placeholder="address_of_legal_heir2" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir2' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir3'+ sNo +'" type="text"   placeholder="address_of_legal_heir3" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir3' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir4'+ sNo +'" type="text"   placeholder="address_of_legal_heir4" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir4' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir5'+ sNo +'" type="text"   placeholder="address_of_legal_heir5" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir5' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="address_of_legal_heir6'+ sNo +'" type="text"   placeholder="address_of_legal_heir6" min="0"style="position:relative;width:90px;" step=".001"  name="address_of_legal_heir6' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="1st_date_of_death'+ sNo +'" type="date"   placeholder="1st_date_of_death" min="0"style="position:relative;width:90px;" step=".001"  name="1st_date_of_death' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="2nd_date_of_death'+ sNo +'" type="date"   placeholder="2nd_date_of_death" min="0"style="position:relative;width:90px;" step=".001"  name="2nd_date_of_death' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="1st_place_of_death'+ sNo +'" type="text"   placeholder="1st_place_of_death" min="0"style="position:relative;width:90px;" step=".001"  name="1st_place_of_death' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="2nd_place_of_death'+ sNo +'" type="text"   placeholder="2nd_place_of_death" min="0"style="position:relative;width:90px;" step=".001"  name="2nd_place_of_death' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="UNPAID_DIVIDEND'+ sNo +'" type="text"   placeholder="UNPAID_DIVIDEND" min="0"style="position:relative;width:90px;" step=".001"  name="UNPAID_DIVIDEND' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="IEPF_DIVIDEND'+ sNo +'" type="text"   placeholder="IEPF_DIVIDEND" min="0"style="position:relative;width:90px;" step=".001"  name="IEPF_DIVIDEND' + sNo + '"   /></td>';

   cols +='<td ><b><input class="order_list no-border-radius" id="no_of_shares_transfer_to_iepf'+ sNo +'" type="text"   placeholder="no_of_shares_transfer_to_iepf" min="0"style="position:relative;width:90px;" step=".001"  name="no_of_shares_transfer_to_iepf' + sNo + '"   /></td>';

    cols +='<td ><b><input class="order_list no-border-radius" id="no_of_shares_lost'+ sNo +'" type="text"   placeholder="no_of_shares_lost" min="0"style="position:relative;width:90px;" step=".001"  name="no_of_shares_lost' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="FINANCIAL_YEARS_FOR_IEPF'+ sNo +'" type="text"   placeholder="FINANCIAL_YEARS_FOR_IEPF" min="0"style="position:relative;width:90px;" step=".001"  name="FINANCIAL_YEARS_FOR_IEPF' + sNo + '"   /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
   
  
    newRow.append(cols); 

    //--- adding new product row
    if (counter == 10) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
	$('#inv_particulars' + sNo).select2(); 
    var or='#inv_particulars'+sNo;
    change_inv_type(or);
  counter++;

  (".percentage1"+sNo).hide();


  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
  
  $("table.order-list").on("change", 'input[name^="inv_rate"]', function (event) {
    calculateRow($(this).closest("tr"));
    calculateGrandTotal();
  
  });

  $("#addedRows").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove();
    overAllGrand();test_skill();
    calculateGrandTotal();
  
  });


//---------- NOTICE FOR CLICK #
var jam = 0;
var sam = "etc";
  $("#rule_notice").on("click", function (event) {
     noticeboard(jam);
     jam++;
  });
  
  $("#inv_emailText").on("click", function (event) {
    noticeboard(sam);
  });
    
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();

}); 


function calculateRow(row) {
var price = +row.find('input[name^="inv_rate"]').val();

}

function calculateGrandTotal() {
var grandTotal = 0;
$("table.order-list").find('input[name^="inv_rate"]').each(function () {
    grandTotal += +$(this).val();
});
$("#grandtotal").text(grandTotal.toFixed(2));
}



 function amountManager(dataPart,rowNo,getText) // Calculating Total 
      { 
           var inv_tax = "#inv_tax"+rowNo;
           var inv_quantity = "#inv_quantity"+rowNo;
           var inv_rate = "#inv_rate"+rowNo;
           var inv_discount = "#inv_discount"+rowNo;
         var inv_total = "#inv_total"+rowNo;
         var inv_nettax = "#inv_nettax"+rowNo;
           var cqnty = 0; var ctax = 0; var crate = 0; var cdiscount = 0; 
         if(getText == "tax")
          {
           cqnty = $(inv_quantity).val();
           ctax = dataPart; // Tax
           crate = $(inv_rate).val();
           cdiscount = $(inv_discount).val();         
          }
          else if(getText == "quantity")
          {
           cqnty = dataPart;  //quantity
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();
           cdiscount = $(inv_discount).val();
          }
          else if(getText == "discount")
          {
           cqnty = $(inv_quantity).val();
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();
           cdiscount = dataPart;  //discount
          }
          else if(getText == "rate")
          {
          cqnty =$(inv_quantity).val();
          ctax = $(inv_tax).val();
          crate = dataPart;  // rate
          cdiscount = $(inv_discount).val();
          }
         
           var camount = cqnty * crate;
           <?php if ($before_dis_gst == 'Yes')
    { ?>
           var discountClaculator = camount*cdiscount/100;  //-- Net discount
           var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
           var totalAmount = (camount -discountClaculator + taxClaculator);
           <?php
    }
    else
    { ?>
           var taxClaculator = camount * ctax/100;  //-- Net Tax  
           var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
           var totalAmount = (camount + taxClaculator) - discountClaculator;
           <?php
    } ?>
                
         
           $(inv_total).val(totalAmount.toFixed(2));
           $(inv_nettax).val(taxClaculator.toFixed(2));
        
      }
function overAllGrand ()         //- function to calculate Grand total 
   {
    var rowfinalCounter = 0;
      var rowfinalCounter = $('#addedRows tr').length-2; //--Calculatin exact rows after being added
      var start = 1;
      var allTotal = 0;
      for(start ; start <= rowfinalCounter; start++)
    { 
       allTotal += parseFloat($("#inv_total" + start).val());//parseFloat($("#inv_total" + start).val());
    }
    $("#grandTotalCal").val(allTotal.toFixed(2));

   
   }
    

</script>


        <div class="col-md-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i>Stage 3 - Add Letter Details
              </div>
            </div>
            <div class="portlet-body form">             
                <form class="horizontal-form" action="letter_stage3.php" id="addUser" method="post">
                    <div class="form-body">
                        <div class="row">
                             



                               <h3 class="form-section"><span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>
                          <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                           <th>S.No.</th>
                                          <th>TICKET ID</th>
                                          <th>CERTIFICATE NO 1</th> 
                                           <th>CERTIFICATE NO 2</th>
                                            <th>CERTIFICATE NO 3</th>
                                            <th>CERTIFICATE NO 4</th>
                                            <th>CERTIFICATE NO 5</th>
                                          <th>DISTINCTIVE NO FROM 1</th>
                                          <th>DISTINCTIVE NO FROM 2</th>
                                          <th>DISTINCTIVE NO FROM 3</th>
                                          <th>DISTINCTIVE NO FROM 4</th>
                                          <th>DISTINCTIVE NO FROM 5</th>
                                          <th>DISTINCTIVE NO TO 1</th>
                                          <th>DISTINCTIVE NO TO 2</th>
                                          <th>DISTINCTIVE NO TO 3</th>
                                          <th>DISTINCTIVE NO TO 4</th>
                                          <th>DISTINCTIVE NO TO 5</th>
                                          <th >SHARES COVERED UNDER CERTIFICATE NO 1</th>
                                         <th class=''>SHARES COVERED UNDER CERTIFICATE NO 2</th>
                                          <th >SHARES COVERED UNDER CERTIFICATE NO 3</th>
                                          <th >SHARES COVERED UNDER CERTIFICATE NO 4</th>
                                          <th >SHARES COVERED UNDER CERTIFICATE NO 5</th>
                                          <th >RTA REFERENCE DATE</th>
                                          <th >1ST LEGAL HEIR</th>
                                          <th >2ND LEGAL HEIR</th>
                                          <th >3RD LEGAL HEIR</th>
                                          <th >4TH LEGAL HEIR</th>
                                          <th >5TH LEGAL HEIR</th>
                                          <th >6TH LEGAL HEIR</th>
                                          <th >AGE OF 1ST LEGAL HEIR</th>
                                          <th >AGE OF 2ND LEGAL HEIR</th>
                                          <th >AGE OF 3RD LEGAL HEIR</th>
                                          <th >AGE OF 4TH LEGAL HEIR</th>
                                          <th >AGE OF 5TH LEGAL HEIR</th>
                                          <th >AGE OF 6TH LEGAL HEIR</th>
                                          <th >RELATION WITH DECEASED OF 1ST HEIR</th>
                                          <th >RELATION WITH DECEASED OF 2ND HEIR</th>
                                          <th >RELATION WITH DECEASED OF 3RD HEIR</th>
                                          <th>RELATION WITH DECEASED OF 4TH HEIR</th>
                                          <th>RELATION WITH DECEASED OF 5TH HEIR</th>
                                          <th>RELATION WITH DECEASED OF 6TH HEIR</th>
                                          <th >ADDRESS OF 1ST LEGAL HEIR</th>
                                          <th >ADDRESS OF 2ND LEGAL HEIR</th>
                                          <th >ADDRESS OF 3RD LEGAL HEIR</th>
                                          <th>ADDRESS OF 4TH LEGAL HEIR</th>
                                          <th>ADDRESS OF 5TH LEGAL HEIR</th>
                                          <th>ADDRESS OF 6TH LEGAL HEIR</th>
                                          <th>1ST DATE OF DEATH</th>
                                          <th>2ND DATE OF DEATH</th>
                                          <th>1ST PLACE OF DEATH</th>
                                          <th>2ND PLACE OF DEATH</th>
                                          <th>UNPAID DIVIDEND</th>
                                          <th>IEPF DIVIDEND</th>
                                          <th>NO OF SHARES TRANSFER TO IEPF</th>
                                          <th>NO OF SHARES LOST</th>
                                          <th>FINANCIAL YEARS FOR IEPF DIVIDEND</th>
                                          
                                          
                                          
                                        <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                       <tr class="jqte-test">
                                        <td>1</td>
                                        <td>
                                          
                                             <select name="inv_particulars1" class="form-control js-example-diacritics select2" data-id="number1" style="width:160px;">
                    <option value="">Select Ticket ID</option><?php echo $department; ?>
                  </select>
                                          
                                        </td>
                                       
                                        <td>
                                          <input name="CERTIFICATE_no11" id="CERTIFICATE_no11" class="form-control" required placeholder="CERTIFICATE_no1" style="width:160px;" >
                                         
                                        <td>
                                            <input class="order_list no-border-radius" type="text" name="CERTIFICATE_no21" id="CERTIFICATE_no21" style="width:60px;"  placeholder="CERTIFICATE_no2"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"  id="CERTIFICATE_no31"  min="1" name="CERTIFICATE_no31" style="width:70px;"  placeholder="CERTIFICATE_no3"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text"   id="CERTIFICATE_no41"  name="CERTIFICATE_no41" style="width:70px;"  placeholder="CERTIFICATE_no41"   />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text"   id="CERTIFICATE_no51"  min="0" step=".001"  name="CERTIFICATE_no51" style="width:60px;"  placeholder="CERTIFICATE_no5"/ >
                                        </td>
                                        <td>
                                            <input class="a_dataaa order_list no-border-radius"  o id="DISTINCTIVE_NO_FROM11"  name="DISTINCTIVE_NO_FROM11" placeholder="DISTINCTIVE_NO_FROM1">
                                            
                                        </td>
                                         <td class="per1">
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_NO_FROM21" 
                                          name="DISTINCTIVE_NO_FROM21" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM2"/>
                                        </td>
                                         <td class="fixed_percent1">
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_NO_FROM31" 
                                          name="DISTINCTIVE_NO_FROM31" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM3" />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_NO_FROM41" name="DISTINCTIVE_NO_FROM41" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM4"/>
                                        </td>

                           

                                 <td>
                                          <input class="order_list no-border-radius" type="text" step=".001" data-toggle="tooltip" title="Milestone Date"   id="DISTINCTIVE_NO_FROM51" name="DISTINCTIVE_NO_FROM51" style="width:60px;"  placeholder="DISTINCTIVE_NO_FROM5"/>
                                        </td>


                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_no_to11" name="DISTINCTIVE_no_to11" style="width:60px;"  placeholder="DISTINCTIVE_no_to11 "/>
                                        </td>
                                       
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_no_to21" name="DISTINCTIVE_no_to21" style="width:60px;"  placeholder="DISTINCTIVE_no_to2"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_no_to31" name="DISTINCTIVE_no_to31" style="width:60px;"  placeholder="DISTINCTIVE_no_to3"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_no_to41" name="DISTINCTIVE_no_to41" style="width:60px;"  placeholder="DISTINCTIVE_no_to41"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="DISTINCTIVE_no_to51" name="DISTINCTIVE_no_to51" style="width:60px;"  placeholder="DISTINCTIVE_no_to5"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="SHARES_COVERED_UNDER_CERTIFICATE_no11" name="SHARES_COVERED_UNDER_CERTIFICATE_no11" style="width:60px;"  placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no1 "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="SHARES_COVERED_UNDER_CERTIFICATE_no21" name="SHARES_COVERED_UNDER_CERTIFICATE_no21" style="width:60px;"  placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no2"/>
                                        </td>

                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="SHARES_COVERED_UNDER_CERTIFICATE_no31" name="SHARES_COVERED_UNDER_CERTIFICATE_no31" style="width:60px;"  placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no3"/>
                                        </td>



                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="SHARES_COVERED_UNDER_CERTIFICATE_no41" name="SHARES_COVERED_UNDER_CERTIFICATE_no41" style="width:60px;"  placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no41"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="SHARES_COVERED_UNDER_CERTIFICATE_no51" name="SHARES_COVERED_UNDER_CERTIFICATE_no51" style="width:60px;"  placeholder="SHARES_COVERED_UNDER_CERTIFICATE_no5 "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="date" step=".001"   id="RTA_REFERENCE_DATE1" name="RTA_REFERENCE_DATE1" style="width:60px;"  placeholder="RTA_REFERENCE_DATE"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="1ST_LEGAL_HEIR1" name="1ST_LEGAL_HEIR1" style="width:60px;"  placeholder="1ST_LEGAL_HEIR"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="2nd_LEGAL_HEIR1" name="2nd_LEGAL_HEIR1" style="width:60px;"  placeholder="2nd_LEGAL_HEIR"/>
                                        </td>
                                         
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="3rd_LEGAL_HEIR1" name="3rd_LEGAL_HEIR1" style="width:60px;"  placeholder="3rd_LEGAL_HEIR"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="4th_LEGAL_HEIR1" name="4th_LEGAL_HEIR1" style="width:60px;"  placeholder="4th_LEGAL_HEIR"/>
                                        </td>
										
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="5th_LEGAL_HEIR1" name="5th_LEGAL_HEIR1" style="width:60px;"  placeholder="5th_LEGAL_HEIR"/>
                                        </td>
										
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="6th_LEGAL_HEIR1" name="6th_LEGAL_HEIR1" style="width:60px;"  placeholder="6th_LEGAL_HEIR"/>
                                        </td>
										
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_1st_legal_hair1" name="age_of_1st_legal_hair1" style="width:60px;"  placeholder="age_of_1st_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_2nd_legal_hair1" name="age_of_2nd_legal_hair1" style="width:60px;"  placeholder="age_of_2nd_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_3rd_legal_hair1" name="age_of_3rd_legal_hair1" style="width:60px;"  placeholder="age_of_3rd_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_4th_legal_hair1" name="age_of_4th_legal_hair1" style="width:60px;"  placeholder="age_of_4th_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_5th_legal_hair1" name="age_of_5th_legal_hair1" style="width:60px;"  placeholder="age_of_5th_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_of_6th_legal_hair1" name="age_of_6th_legal_hair1" style="width:60px;"  placeholder="age_of_6th_legal_hair"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_11" name="relation_with_deceased_of_heir_11" style="width:60px;"  placeholder="relation_with_deceased_of_heir_1  "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_21" name="relation_with_deceased_of_heir_21" style="width:60px;"  placeholder="relation_with_deceased_of_heir_2"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_31" name="relation_with_deceased_of_heir_31" style="width:60px;"  placeholder="relation_with_deceased_of_heir_3 "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_41" name="relation_with_deceased_of_heir_41" style="width:60px;"  placeholder="relation_with_deceased_of_heir_4"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_61" name="relation_with_deceased_of_heir_51" style="width:60px;"  placeholder="relation_with_deceased_of_heir_5"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="relation_with_deceased_of_heir_61" name="relation_with_deceased_of_heir_61" style="width:60px;"  placeholder="relation_with_deceased_of_heir_6"/>
                                        </td>

                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir11" name="address_of_legal_heir11" style="width:60px;"  placeholder="address_of_legal_heir1 "/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir21" name="address_of_legal_heir21" style="width:60px;"  placeholder="address_of_legal_heir2 "/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir31" name="address_of_legal_heir31" style="width:60px;"  placeholder="address_of_legal_heir3"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir41" name="address_of_legal_heir41" style="width:60px;"  placeholder="address_of_legal_heir4"/>
                                        </td>
										
										
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir51" name="address_of_legal_heir51" style="width:60px;"  placeholder="address_of_legal_heir5"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="address_of_legal_heir61" name="address_of_legal_heir61" style="width:60px;"  placeholder="address_of_legal_heir6"/>
                                        </td>

  
                                        <td>
                                          <input class="order_list no-border-radius" type="date" step=".001"   id="1st_date_of_death1" name="1st_date_of_death1" style="width:60px;"  placeholder="1st_date_of_death"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="date" step=".001"   id="2nd_date_of_death1" name="2nd_date_of_death1" style="width:60px;"  placeholder="2nd_date_of_death"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="1st_place_of_death1" name="1st_place_of_death1" style="width:60px;"  placeholder="1st_place_of_death"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="2nd_place_of_death1" name="2nd_place_of_death1" style="width:60px;"  placeholder="2nd_place_of_death"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="UNPAID_DIVIDEND1" name="UNPAID_DIVIDEND1" style="width:60px;"  placeholder="UNPAID_DIVIDEND"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="IEPF_DIVIDEND1" name="IEPF_DIVIDEND1" style="width:60px;"  placeholder="IEPF_DIVIDEND"/>
                                        </td>

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="no_of_shares_transfer_to_iepf1" name="no_of_shares_transfer_to_iepf1" style="width:60px;"  placeholder="no_of_shares_transfer_to_iepf"/>
                                        </td>





                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="no_of_shares_lost1" name="no_of_shares_lost1" style="width:60px;"  placeholder="no_of_shares_lost"/>
                                        </td>




                                        




                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="FINANCIAL_YEARS_FOR_IEPF1" name="FINANCIAL_YEARS_FOR_IEPF1" style="width:60px;"  placeholder="FINANCIAL_YEARS_FOR_IEPF"/>
                                        </td>

                                        
                                        <td>&nbsp;</td>
                                        </tr>
                                      </tbody>
                                      <tbody>
                                        <tr>
                                          <td  colspan="2">
                                          </td>
                                          <td colspan="3">
                                              
                                              <input type="text" style="width:100%;main-height:25px;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly />
                                          </td>
                                          <td  colspan="2">                                           
                                              Total in INR :
                                          </td>
                                          <td colspan="3"> 
                                                            <input type="text" style="main-height:25px;height:100%; font-weight:bold; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly />
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                              <!--table starts-->
                            </div>
                          </div>






<script>
  
function calculate_share(id){

  console.log("hello");

  var no_of_shares = $("#inv_quantity"+id).val();
  var price_of_shares = $("#uom_number"+id).val();

  final = no_of_shares * price_of_shares;

  $("#inv_rate"+id).val(final);
}



function get_hsn(id,g){

  if(id == 2){

     $(".per"+g).show();
    $(".fixed_percent"+g).show();
}else if(id == 1){
    $(".fixed_percent"+g).show();
    $(".per"+g).hide();

}

else{
    $(".per"+g).hide();
    $(".fixed_percent"+g).hide();

}

}



function fixed_fee(id){


var value_of_sahres= $("#inv_rate"+id).val();
var percentage= $("#percentage"+id).val();

console.log(value_of_sahres);
console.log(percentage);

var cal  = value_of_sahres * percentage / 100;

var set = $("#fixed_percent_cal"+id).val(cal);


}

</script>







                              



                                     <!--<div class="clearfix"></div>-->
                                          <?php
                                          $qry_cust="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
                                          $rst_cust = mysql_query($qry_cust, $db) or die (mysql_error($db));
                                          $row_cust = mysql_fetch_assoc($rst_cust); 
                                            if($row_cust['setup_custom'] =='Activate'){ 
                                                if($row_cust['dob_set'] =='Yes'){ 
                                              ?>
                                              <div class="col-md-4">
                                                  <div class="form-group">
                                                    <label class="control-label">D.O.B</label>
                                                     <input class="form-control " type="text" id="c_dob" name="c_dob" value="" >
                                                  </div>
                                                </div>

                                              <?php
                                                }
                                                 if($row_cust['dom_set'] =='Yes'){ 
                                              ?>
                                              <div class="col-md-4">
                                                  <div class="form-group">
                                                    <label class="control-label">D.O.M</label>
                                                     <input class="form-control " type="text" id="c_dom" name="c_dom" value="" >
                                                  </div>
                                                </div>

                                              <?php
                                                }
                                      if($row_cust['other_info'] =='Yes'){ 
                                      $qrycat="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                     $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                      $cat='';
                                      $ipi=1;
                                      while($row_cat = mysql_fetch_assoc($rscat))
                                      { $ipi++;
                                      $v_id =$row_cat['col_order'];
                                        $cus_val ='';//$rowre['extra_col'.$v_id];
                                          if($row_cat['type'] == 'select'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                  <select class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>"  >
                                                      <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                      <?php  foreach($df as $re)
                                                          {
                                                          $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                          echo "<option $d_d value='$re'>$re</option>";
      //                                                        echo $re;
                                                          }
                                                          ?>
                                                    </select>
                                                </div>
                                            </div>     
                                          <?php
                                          }elseif($row_cat['type'] == 'radio'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                   <div class="checkbox">
                                                        <?php  foreach($df as $re)
                                                          {
                                                             $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                            echo ' <label>
                                                          <input type="radio" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                        '.$re.'
                                                      </label>';
                                                          }
                                                          ?>

                                                    </div>

                                                </div>
                                            </div>      
                                          <?php
                                          }elseif($row_cat['type'] == 'checkbox'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                   <div class="checkbox">
                                                        <?php  foreach($df as $re)
                                                          {
                                                            $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                            echo ' <label>
                                                          <input type="checkbox" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                        '.$re.'
                                                      </label>';
                                                          }
                                                          ?>

                                                    </div>

                                                </div>
                                            </div>     
                                          <?php
                                          }elseif($row_cat['type'] == 'textarea'){
                                                ?> 
                                      <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                              <textarea class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?>><?php echo $cus_val;?></textarea>
                                            </div>
                                        </div>     
                                      <?php
                                          }
                                          else{
                                       ?> 
                                      <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                              <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                            </div>
                                        </div>     
                                      <?php
                                          }
                                          if($ipi%3==0){
                                              echo ' <div class="clearfix"></div>';
                                          }
                                      }
                                                }
                                            }
                                          ?>
                                      </div>
                    </div> 
                  <div class="form-actions left">       
                      <input type="hidden" name="p" value="1"/>
                    <button class="btn blue" type="submit" name="update_customer">Add Letter Details</button>
                  </div>
              </form>
  
        </div>
        </div>
    </div>




                          
                    <!--add user contact form starts here-->
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
       <script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
  $('#c_dob').datepick();
  $('#c_dom').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
    <?php include_once("footer.php");
  }
 ?>
