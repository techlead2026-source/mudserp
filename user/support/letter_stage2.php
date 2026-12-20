<?php


include_once('chklogin.php');
$qrytra="select * from script_master where company='".$_SESSION['company']."' order by script_name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $script.='<option value="'.$rst['script_name'].'">'.$rst['script_name'].'</option>';
      }
      $qry_department="select *  from support_tktdetails where company_id='".$_SESSION['company_id']."' order by tkt_id";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $departmen='';
     while($row_department = mysqli_fetch_array($rs_department))
      {
        // print_r($row_department);
        // die;
          if ($row_department['sub_ticket']) {
    # code...
    if ($row_department['sub_ticket'] == ' A') {
          $tkt_id = $row_department['tkt_id'].$row_department['sub_ticket'];
          // $tkt_id = $row_department['tkt_id'];
    }else{

     $tkt_id = $row_department['sub_ticket'];
     // $tkt_id = $row_department['tkt_id'];
    }
  }else{
     $tkt_id = $row_department['tkt_id'];
  }
          $departmen.='<option value="'.$row_department['tkt_id'].'">'.$tkt_id.'</option>';
      }

if ($val==1)
    {

    visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Add User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
 
   if (isset($_POST['update_customer'])){

  $variable = array(1,2,3,4,5);

  // print_r($_POST);

  // die;

  foreach ($variable as $key => $value) {




    $ticket_id = "inv_particulars".$value;
    $ticket_id = $_POST[$ticket_id];


    if (!empty($ticket_id)) {
      # code...
    

     $type_of_case = "type_of_case".$value;
    $type_of_case = $_POST[$type_of_case];

     $st_holder_name = "1st_holder_name".$value;
    $st_holder_name = $_POST[$st_holder_name];


     $caring_of_1stholder = "caring_of_1stholder".$value;
    $caring_of_1stholder = $_POST[$caring_of_1stholder];


     $age_1st = "age_1st".$value;
    $age_1st = $_POST[$age_1st];


     $type_of_case = "type_of_case".$value;
    $type_of_case = $_POST[$type_of_case];


     $adress_1st = "adress_1st".$value;
    $adress_1st = $_POST[$adress_1st];


     $pan_1st = "pan_1st".$value;
    $pan_1st = $_POST[$pan_1st];

     $nd_holder_name = "2nd_holder_name".$value;
    $nd_holder_name = $_POST[$nd_holder_name];

     $caring_of_2stholder = "caring_of_2stholder".$value;
    $caring_of_2stholder = $_POST[$caring_of_2stholder];

     $age_2nd = "age_2nd".$value;
    $age_2nd = $_POST[$age_2nd];
 
     $adress_2nd = "adress_2nd".$value;
    $adress_2nd = $_POST[$adress_2nd];

     $pan_2nd = "pan_2nd".$value;
    $pan_2nd = $_POST[$pan_2nd];

     $rd_holder_name = "3rd_holder_name".$value;
    $rd_holder_name = $_POST[$rd_holder_name];

     $caring_of_3stholder = "caring_of_3stholder".$value;
    $caring_of_3stholder = $_POST[$caring_of_3stholder];

     $age_3rd = "age_3rd".$value;
    $age_3rd = $_POST[$age_3rd];

    $adress_3rd = "adress_3rd".$value;
    $adress_3rd = $_POST[$adress_3rd];


    $pan_3rd = "pan_3rd".$value;
    $pan_3rd = $_POST[$pan_3rd];


    $aadhar = "aadhar".$value;
    $aadhar = $_POST[$aadhar];


    $mobile_no = "mobile_no".$value;
    $mobile_no = $_POST[$mobile_no];


    $email_id = "email_id".$value;
    $email_id = $_POST[$email_id];


    $new_cml = "new_cml".$value;
    $new_cml = $_POST[$new_cml];


    $company_name = "company_name".$value;
    $company_name = $_POST[$company_name];


    $register_office_address = "register_office_address".$value;
    $register_office_address = $_POST[$register_office_address];


    $number_of_shares = "number_of_shares".$value;
    $number_of_shares = $_POST[$number_of_shares];


    $folio_old_cml = "folio_old_cml".$value;
    $folio_old_cml = $_POST[$folio_old_cml];


    $rta_name = "rta_name".$value;
    $rta_name = $_POST[$rta_name];


    $rta_adrees = "rta_adrees".$value;
    $rta_adrees = $_POST[$rta_adrees];


    $rta_phone = "rta_phone".$value;
    $rta_phone = $_POST[$rta_phone];


    $rta_mail = "rta_mail".$value;
    $rta_mail = $_POST[$rta_mail];


    $bank_name = "bank_name".$value;
    $bank_name = $_POST[$bank_name];


      $branch = "branch".$value;
    $branch = $_POST[$branch];


      $bank_address = "bank_address".$value;
    $bank_address = $_POST[$bank_address];


      $ifsc = "ifsc".$value;
    $ifsc = $_POST[$ifsc];



      $old_address = "old_address".$value;
    $old_address = $_POST[$old_address];



      $old_name = "old_name".$value;
    $old_name = $_POST[$old_name];



      $adhar_card_name = "adhar_card_name".$value;
    $adhar_card_name = $_POST[$adhar_card_name];

      $share_certifacte_name = "share_certifacte_name".$value;
    $share_certifacte_name = $_POST[$share_certifacte_name];


      $bank_name_holder = "bank_name_holder".$value;
    $bank_name_holder = $_POST[$bank_name_holder];


      $adhar_card_name = "adhar_card_name".$value;
    $adhar_card_name = $_POST[$adhar_card_name];


    $cml_holder_name = "cml_holder_name".$value;
    $cml_holder_name = $_POST[$cml_holder_name];

    $st_decesaed_name = "1st_decesaed_name".$value;
    $st_decesaed_name = $_POST[$st_decesaed_name];

    $nd_decesaed_name = "2nd_decesaed_name".$value;
    $nd_decesaed_name = $_POST[$nd_decesaed_name];
        
        $account_no = "account_no".$value;
    $account_no = $_POST[$account_no];

 $pin_code = "pin_code".$value;
    $pin_code = $_POST[$pin_code];





 $query1="INSERT INTO letter_stage2 set ". "ticket_id='".mysql_real_escape_string($ticket_id)."',
                   
                   ". "1st_holder_name='".mysql_real_escape_string($st_holder_name)."',
                   ". "caring_of_1stholder='".mysql_real_escape_string($caring_of_1stholder)."',
                   ". "age_1st='".mysql_real_escape_string($age_1st)."',
                    ". "adress_1st='".mysql_real_escape_string($adress_1st)."',
                   ". "pan_1st='".mysql_real_escape_string($pan_1st)."',
                   ". "2nd_holder_name='".mysql_real_escape_string($nd_holder_name)."',
                   ". "caring_of_2stholder='".mysql_real_escape_string($caring_of_2stholder)."',
                   ". "age_2nd='".mysql_real_escape_string($age_2nd)."',

                   ". "adress_2nd='".mysql_real_escape_string($adress_2nd)."',
                   ". "pan_2nd='".mysql_real_escape_string($pan_2nd)."',
                   ". "3rd_holder_name='".mysql_real_escape_string($rd_holder_name)."',
                   ". "caring_of_3stholder='".mysql_real_escape_string($caring_of_3stholder)."',
                   ". "age_3rd='".mysql_real_escape_string($age_3rd)."',
                   ". "adress_3rd='".mysql_real_escape_string($adress_3rd)."',
                   ". "pan_3rd='".mysql_real_escape_string($pan_3rd)."',
                   ". "aadhar='".mysql_real_escape_string($aadhar)."',
                   ". "mobile_no='".mysql_real_escape_string($mobile_no)."',
                   ". "email_id='".mysql_real_escape_string($email_id)."',
                   ". "new_cml='".mysql_real_escape_string($new_cml)."',
                   ". "company_name='".mysql_real_escape_string($company_name)."',
                   ". "register_office_address='".mysql_real_escape_string($register_office_address)."',
                   ". "number_of_shares='".mysql_real_escape_string($number_of_shares)."',
                   ". "folio_old_cml='".mysql_real_escape_string($folio_old_cml)."',
                   ". "rta_name='".mysql_real_escape_string($rta_name)."',
                   ". "rta_adrees='".mysql_real_escape_string($rta_adrees)."',
                   ". "rta_phone='".mysql_real_escape_string($rta_phone)."',
                   ". "rta_mail='".mysql_real_escape_string($rta_mail)."',
                   ". "bank_name='".mysql_real_escape_string($bank_name)."',
                   ". "branch='".mysql_real_escape_string($branch)."',
                   ". "bank_address='".mysql_real_escape_string($bank_address)."',
                   ". "ifsc='".mysql_real_escape_string($ifsc)."',
                   ". "account_no='".mysql_real_escape_string($account_no)."',
                     ". "old_address='".mysql_real_escape_string($old_address)."',
                   ". "old_name='".mysql_real_escape_string($old_name)."',
                   ". "adhar_card_name='".mysql_real_escape_string($adhar_card_name)."',
                   ". "share_certifacte_name='".mysql_real_escape_string($share_certifacte_name)."',
                   ". "bank_name_holder='".mysql_real_escape_string($bank_name_holder)."',
                   ". "cml_holder_name='".mysql_real_escape_string($cml_holder_name)."',
                   ". "1st_decesaed_name='".mysql_real_escape_string($st_decesaed_name)."',
                   ". "2nd_decesaed_name='".mysql_real_escape_string($nd_decesaed_name)."',
                   ". "pin_code='".mysql_real_escape_string($pin_code)."',

          
                   
                   company='".$_SESSION['company']."',
                   created_by = '".$_SESSION['user']."' ";

     // print_r($query1);


     // die;
          $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        }
}


// die;
visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
    print'<script>alert ("Data Save  Successfully");</script>'; 
$xyz =  "letter_master.php?p=".$_REQUEST['p'];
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
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="customers.php?p=1"><i class="fa fa-user"></i>Service Desk</a></li>
            <li class="active">Stage 2 - Add Letter Details</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Stage 2 - Add Letter Details</h1>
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

  cols +='<td > <Select    data-id="number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '"  required placeholder="TICKET ID  " style="width:160px;" class="form-control" >  <option value="">Select Ticket ID</option><?php echo $departmen; ?>
                  </select></td>';

  // cols +='<td><b><select name="type_of_case'+ sNo +'" id="type_of_case'+ sNo +'" class="form-control" placeholder="Shares" style="width:160px;" >  <option value="">Select Type</option><option value="First">Normal</option><option value="Second">Transmission</option><option value="Third">Only ISR Forms</option></select></b></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="1st_holder_name'+ sNo +'" type="text"  name="1st_holder_name' + sNo + '"  style="width:60px;" placeholder="1ST HOLDER NAME " /></b></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="caring_of_1stholder'+ sNo +'" type="text"   name="caring_of_1stholder' + sNo + '" style="width:70px;" placeholder="CARING OF 1ST HOLDER  " /></b></td>';

   cols +='<td ><b><input class="order_list no-border-radius" id="age_1st'+ sNo +'" type="text"  name="age_1st' + sNo + '"  style="width:60px;" placeholder="AGE OF 1ST HOLDER  " /></b></td>';

    cols +='<td ><b><input class="order_list no-border-radius" id="adress_1st'+ sNo +'" type="text"   min="0" step=".001"  name="adress_1st' + sNo + '" style="width:60px;" placeholder="ADDRESS OF 1ST HOLDER  "/></b></td>';

  cols +='<td ><b> <input class="a_dataaa order_list no-border-radius"  id="pan_1st'+sNo+'"   name="pan_1st'+sNo+'" placeholder="PAN of 1ST HOLDER "></b></td>';

  cols += '<td class="per'+sNo+'"><input class="order_list no-border-radius" type="text" step=".001"   id="2nd_holder_name'+sNo+'"  name="2nd_holder_name'+sNo+'" style="width:60px;"  placeholder="2ND HOLDER NAME "/></td>';

  cols += '<td class="fixed_percent'+sNo+'"><input class="order_list no-border-radius" type="text" step=".001"   id="caring_of_2stholder'+sNo+'" name="caring_of_2stholder'+sNo+'" style="width:60px;"  placeholder="CARING OF 2ND HOLDER " /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="age_2nd'+ sNo +'" type="text"   placeholder="AGE OF 2ND HOLDER " min="0"style="position:relative;width:90px;" step=".001"  name="age_2nd' + sNo + '"   /></td>';
    
  // cols +='<td ><b><input class="order_list no-border-radius" id="inv_total'+ sNo +'" type="hidden"   placeholder="Advance" min="0"style="position:relative;width:90px;" step=".001"  name="inv_total' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" data-toggle="tooltip" title="Milestone Date" id="adress_2nd'+ sNo +'"  type="text"   placeholder="adress_2nd" min="0"style="position:relative;width:90px;" step=".001" placeholder="adress_2nd"  name="adress_2nd' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="pan_2nd'+ sNo +'" type="text"   placeholder="pan_2nd" min="0"style="position:relative;width:90px;" step=".001"  name="pan_2nd' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="3rd_holder_name'+ sNo +'" type="text"   placeholder="3rd_holder_name" min="0"style="position:relative;width:90px;" step=".001"  name="3rd_holder_name' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="caring_of_3stholder'+ sNo +'" type="text"   placeholder="caring_of_3stholder" min="0"style="position:relative;width:90px;" step=".001"  name="caring_of_3stholder' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="age_3rd'+ sNo +'" type="text"   placeholder="age_3rd" min="0"style="position:relative;width:90px;" step=".001"  name="age_3rd' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="adress_3rd'+ sNo +'" type="text"   placeholder="adress_3rd" min="0"style="position:relative;width:90px;" step=".001"  name="adress_3rd' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="pan_3rd'+ sNo +'" type="text"   placeholder="pan_3rd" min="0"style="position:relative;width:90px;" step=".001"  name="pan_3rd' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="aadhar'+ sNo +'" type="text"   placeholder="aadhar" min="0"style="position:relative;width:90px;" step=".001"  name="aadhar' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="mobile_no'+ sNo +'" type="text"   placeholder="mobile_no" min="0"style="position:relative;width:90px;" step=".001"  name="mobile_no' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="email_id'+ sNo +'" type="text"   placeholder="email_id" min="0"style="position:relative;width:90px;" step=".001"  name="email_id' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="new_cml'+ sNo +'" type="text"   placeholder="new_cml" min="0"style="position:relative;width:90px;" step=".001"  name="new_cml' + sNo + '"   /></td>';

  cols += '<td><select class="form-control" name="company_name" id="company_name" style="width:60px;" required placeholder="" onchange="script_get(this,'+ sNo +')"   > <option value="">Select Script</option><?php echo $script; ?></select></td>';


  // cols +='<td ><b><input class="order_list no-border-radius" id="company_name'+ sNo +'" type="text"   placeholder="company_name" min="0"style="position:relative;width:90px;" step=".001"  name="company_name' + sNo + '"   /></td>';



  cols +='<td ><b><input class="order_list no-border-radius" id="register_office_address'+ sNo +'" type="text"   placeholder="register_office_address" min="0"style="position:relative;width:90px;" readonly step=".001"  name="register_office_address' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="number_of_shares'+ sNo +'" type="text"   placeholder="number_of_shares" min="0"style="position:relative;width:90px;" step=".001"  name="number_of_shares' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="folio_old_cml'+ sNo +'" type="text"   placeholder="folio_old_cml " min="0"style="position:relative;width:90px;" step=".001"  name="folio_old_cml' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="rta_name'+ sNo +'" type="text"   placeholder="RTA Name" min="0"style="position:relative;width:90px;" step=".001"  name="rta_name' + sNo + '" readonly  /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="rta_adrees'+ sNo +'" type="text"   placeholder="rta_addrees" min="0"style="position:relative;width:90px;" step=".001"  name="rta_adrees' + sNo + '" readonly  /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="rta_phone'+ sNo +'" type="text"   placeholder="RTA Phone" min="0"style="position:relative;width:90px;" step=".001"  name="rta_phone' + sNo + '"  readonly /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="rta_mail'+ sNo +'" type="text"   placeholder="RTA mail" min="0"style="position:relative;width:90px;" step=".001"  name="rta_mail' + sNo + '" readonly  /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="bank_name'+ sNo +'" type="text"   placeholder="bank_name" min="0"style="position:relative;width:90px;" step=".001"  name="bank_name' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="branch'+ sNo +'" type="text"   placeholder="branch" min="0"style="position:relative;width:90px;" step=".001"  name="branch' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="bank_address'+ sNo +'" type="text"   placeholder="bank_address" min="0"style="position:relative;width:90px;" step=".001"  name="bank_address' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="ifsc'+ sNo +'" type="text"   placeholder="ifsc" min="0"style="position:relative;width:90px;" step=".001"  name="ifsc' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="account_no'+ sNo +'" type="text"   placeholder="account_no" min="0"style="position:relative;width:90px;" step=".001"  name="account_no' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="1st_decesaed_name'+ sNo +'" type="text"   placeholder="1st_decesaed_name" min="0"style="position:relative;width:90px;" step=".001"  name="1st_decesaed_name' + sNo + '"   /></td>';


  cols +='<td ><b><input class="order_list no-border-radius" id="2nd_decesaed_name'+ sNo +'" type="text"   placeholder="2nd_decesaed_name" min="0"style="position:relative;width:90px;" step=".001"  name="2nd_decesaed_name' + sNo + '"   /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols); 

    //--- adding new product row
    if (counter == 10) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("#addedRows").append(newRow);
    var or='#inv_particulars'+sNo;
    change_inv_type(or);
  counter++;

  $(".percentage1"+sNo).hide();


  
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

<script>
  function script_get(obj,id)
{

  
   var pat = $(obj).val();

   var pat2 = '#rta_name'+id;
   var pat3 = '#register_office_address'+id;
   var pat4 = '#rta_phone'+id;
   var pat5 = '#rta_mail'+id;
   var pat6 = '#rta_adrees'+id;
   var pat7 = '#register_office_address'+id;
   // alert(pat3+''+pat2);
   console.log(pat2);
    $.post('script_get.php', {id:pat}, function(result){            
            $(pat2).val(result.rta_name);
            $(pat3).val(result.registered_address);
            $(pat4).val(result.rta_contact);
            $(pat5).val(result.rta_email);
            $(pat6).val(result.rta_address);
            $(pat7).val(result.rta_pin_code);
           // alert(result); 
//             window.location=document.URL;
            
        });
}
</script>
  <ul class="nav navbar-nav navbar-right">
  <li class="cus-btn"><a data-toggle="modal" title="Add Script" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Script </h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="add_script.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="form-body">
            



                           <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_name" id="script_name" placeholder="SAC ID" type="text" >
                              </div>
                            </div>
                          </div>



                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Registered Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="registered_address" id="sac" placeholder="registered_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_code" id="sac" placeholder="script_code" type="text" >
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Base on formula</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="price_base" id="sac" placeholder="price_base" type="text" >
                              </div>
                            </div>
                          </div>


                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_name" id="sac" placeholder="rta_name" type="text" >
                              </div>
                            </div>
                          </div>





                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Contact</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_contact" id="sac" placeholder="rta_contact" type="text" >
                              </div>
                            </div>
                          </div>


                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Email ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_email" id="sac" placeholder="rta_email" type="text" >
                              </div>
                            </div>
                          </div>



                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_address" id="sac" placeholder="rta_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">RTA Pin Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_pin_code" id="gst" placeholder="rta_pin_code" type="text" >
                              </div>
                            </div>
                          </div>      
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" class="btn btn-circle blue" value="Add Script" />
                <input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>       <!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
          </ul>

        <div class="col-md-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> Stage 2 - Add Letter   Details 





              </div>
            </div>

            <div class="portlet-body form">             
                <form class="horizontal-form" action="letter_stage2.php" id="addUser" method="post">
                    <div class="form-body">
                        <div class="row">
                             



                              <!-- <h3 class="form-section"><span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>-->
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
                                          <!-- <th>TYPE OF CASES</th>  -->
                                          <th>1ST HOLDER NAME</th>
                                          <th>CARING OF 1ST HOLDER</th>
                                          <th >AGE OF 1ST HOLDER</th>
                                          <th>ADDRESS OF 1ST HOLDER</th>
                                          <th>PAN of 1ST HOLDER</th>
                                          <th class="">2ND HOLDER NAME</th>
                                          <th class=''>CARING OF 2ND HOLDER</th>
                                          <th >AGE OF 2ND HOLDER</th>
                                          <th >ADDRESS OF 2ND HOLDER</th>
                                          <th >PAN OF 2ND HOLDER</th>
                                          <th >3RD HOLDER NAME</th>
                                          <th >CARING OF 3RD HOLDER</th>
                                          <th >AGE OF 3RD HOLDER</th>
                                          <th >ADDRESS of 3RD HOLDER</th>
                                          <th >PAN OF 3RD HOLDER</th>
                                          <th >AADHAR</th>
                                          <th >MOBILE NO</th>
                                          <th >EMAIL ID </th>
                                         <th >ISRN</th>
                                          <th >COMPANY NAME</th>
                                          <th >REGISTERED OFFICE ADDRESS</th>
                                          <th >NUMBER OF SHARES</th>
                                          <th >FOLIO/OLD CML</th>
                                          <th >RTA NAME</th>
                                          <th >RTA ADDRESS</th>
                                          <th >RTA PHONE NO</th>
                                          <th >RTA MAIL ID</th>
                                          <th >BANK NAME</th>
                                          <th >BRANCH</th>
                                          <th >BANK ADDRESS</th>
                                          <th >IFSC</th>
                                          <th >ACCOUNT NO</th>
                                          <th >1ST DECEASED NAME</th>
                                          <th >2ND DECEASED NAME</th>
                                         <th >Face Value</th>
                                          <th >Shares in Words</th>
                                          <th >Client ID</th>
                                          <th >Share Certifacte Name</th>
                                          <th >Bank Holder Name</th>
                                          <th >CML Holder Name </th>
                                          <th >Pin Code </th>
                                          
                                          
                                        <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                        <td>

                                           <select name="inv_particulars1" class="form-control js-example-diacritics select2 " data-id="number1" onchange ="getdet(this.value)" style="width:160px;">
                    <option value="">Select Ticket ID</option><?php echo $departmen; ?>
                  </select>
                                          
                                             
                                        </td>
                                       
                                        <!-- <td>
                                          <select name="type_of_case1" id="type_of_case1" class="form-control" placeholder="type_of_case1" style="width:160px;" >
                    <option value="">Select Type</option>
                    <option value="First">Normal</option>
                    <option value="Second">Transmission</option>
                    <option value="Third">Only ISR Forms</option>
                  </select>
                </td> -->
                                         
                                        <td>
                                            <input class="order_list no-border-radius" type="text" name="1st_holder_name1" id="1st_holder_name1" style="width:60px;" required placeholder="1ST HOLDER NAME  "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"  id="caring_of_1stholder1"  min="1" name="caring_of_1stholder1" style="width:70px;" required placeholder="CARING OF 1ST HOLDER "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text"   id="age_1st1"  name="age_1st1" style="width:70px;"  placeholder="AGE OF 1ST HOLDER "   />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text"   id="adress_1st1"  min="0" step=".001"  name="adress_1st1" style="width:60px;"  placeholder="ADDRESS OF 1ST HOLDER  "/ >
                                        </td>
                                        <td>
                                            <input class="a_dataaa order_list no-border-radius" required o id="pan_1st1"  name="pan_1st1" placeholder="PAN of 1ST HOLDER ">
                                            
                                        </td>
                                         <td class="per1">
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="2nd_holder_name1" 
                                          name="2nd_holder_name1" style="width:60px;"  placeholder="2ND HOLDER NAME "/>
                                        </td>
                                         <td class="fixed_percent1">
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="caring_of_2stholder1" 
                                          name="caring_of_2stholder1" style="width:60px;"  placeholder="CARING OF 2ND HOLDER  " />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_2nd1" name="age_2nd1" style="width:60px;"  placeholder="AGE OF 2ND HOLDER  "/>
                                        </td>

                           

                                 <td>
                                          <input class="order_list no-border-radius" type="text" step=".001" data-toggle="tooltip" title="Milestone Date"   id="adress_2nd1" name="adress_2nd1" style="width:60px;"  placeholder="ADDRESS OF 2ND HOLDER "/>
                                        </td>


                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="pan_2nd1" name="pan_2nd1" style="width:60px;"  placeholder="PAN OF 2ND HOLDER  "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="3rd_holder_name1" name="3rd_holder_name1" style="width:60px;"  placeholder="3RD HOLDER NAME   "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="caring_of_3stholder1" name="caring_of_3stholder1" style="width:60px;"  placeholder="CARING OF 3RD HOLDER "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="age_3rd1" name="age_3rd1" style="width:60px;"  placeholder="AGE OF 3RD HOLDER  "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="adress_3rd1" name="adress_3rd1" style="width:60px;"  placeholder="ADDRESS of 3RD HOLDER  "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="pan_3rd1" name="case_of_name_change1" style="width:60px;"  placeholder="PAN OF 3RD HOLDER   "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="aadhar1" name="Address_Change1" style="width:60px;"  placeholder="AADHAR "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="mobile_no1" name="mobile_no1" style="width:60px;"  placeholder="MOBILE NO  "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="email_id1" name="email_id1" style="width:60px;"  placeholder="EMAIL ID "/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="new_cml1" name="new_cml1" style="width:60px;"  placeholder="ISRN  "/>
                                        </td>


                                        <td>
                                            <select class="form-control" name="company_name1" id="company_name1" style="width:60px;" required placeholder="" onchange="script_get(this,1)" /> <option value="">Select Script</option><?php echo $script; ?>
                                        </td>


<!--                                          <td>
                                          <input readonly class="order_list no-border-radius" type="text" step=".001"   id="company_name1" name="company_name1" style="width:60px;"  placeholder="COMPANY NAME "/>
                                        </td>
 -->                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="register_office_address1" name="register_office_address1" style="width:60px;"  placeholder="REGISTERED OFFICE ADDRESS   "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="number_of_shares1" name="number_of_shares1" style="width:60px;"  placeholder="NUMBER OF SHARES  "/>
                                        </td>
                                         
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="folio_old_cml1" name="folio_old_cml1" style="width:60px;"  placeholder="FOLIO/OLD CML   "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="rta_name1" name="rta_name1" style="width:60px;"  placeholder="RTA NAME  " readonly />
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="rta_adrees1" name="rta_adrees1" style="width:60px;"  placeholder="RTA ADDRESS    " readonly/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="rta_phone1" name="rta_phone1" style="width:60px;"  placeholder="RTA PHONE NO  " readonly/>
                                        </td>
                                         <td>
                                          <input readonly class="order_list no-border-radius" type="text" step=".001"   id="rta_mail1" name="rta_mail1" style="width:60px;"  placeholder="RTA MAIL ID   "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="bank_name1" name="bank_name1" style="width:60px;"  placeholder="BANK NAME   "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="branch1" name="branch1" style="width:60px;"  placeholder="BRANCH  "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="bank_address1" name="bank_address1" style="width:60px;"  placeholder="BANK ADDRESS  "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="ifsc1" name="ifsc1" style="width:60px;"  placeholder="IFSC "/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="account_no1" name="account_no1" style="width:60px;"  placeholder="ACCOUNT NO  "/>
                                        </td>

                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="1st_decesaed_name1" name="1st_decesaed_name1" style="width:60px;"  placeholder="1ST DECEASED NAME  "/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="2nd_decesaed_name1" name="2nd_decesaed_name1" style="width:60px;"  placeholder="2ND DECEASED NAME"/>
                                        </td>



                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="old_address" name="old_address1" style="width:60px;"  placeholder="Face Value"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="old_name" name="old_name1" style="width:60px;"  placeholder="Shares in Words"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="adhar_card_name" name="adhar_card_name1" style="width:60px;"  placeholder="Client ID"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="share_certifacte_name" name="share_certifacte_name1" style="width:60px;"  placeholder="Share Certifacte  Name"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="bank_name_holder" name="bank_name_holder1" style="width:60px;"  placeholder="Bank Holder Name"/>
                                        </td>

                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="cml_holder_name" name="cml_holder_name1" style="width:60px;"  placeholder="CML Holder Name"/>
                                        </td>
<td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="pin_code" name="pin_code1" style="width:60px;"  placeholder="Pin Code"/>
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
                                                     <input class="form-control " type="text" id="c_dob" name="c_dob" value="" required>
                                                  </div>
                                                </div>

                                              <?php
                                                }
                                                 if($row_cust['dom_set'] =='Yes'){ 
                                              ?>
                                              <div class="col-md-4">
                                                  <div class="form-group">
                                                    <label class="control-label">D.O.M</label>
                                                     <input class="form-control " type="text" id="c_dom" name="c_dom" value="" required>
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
	   
	   function getdet(ticket_id){

    if(ticket_id != ""){

        $.ajax({
            url: 'get_det.php',
            type: 'GET',
            data: {ticket_id: ticket_id},
            dataType: 'json',
            success: function(response){
				
				//alert(response.mobile);

                $('#mobile_no1').val(response.mobile);
                $('#email_id1').val(response.email);

            }
        });

    }
}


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
