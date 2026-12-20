<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {  
		 // ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
		 
		 		$qry_gst = "SELECT * FROM `select_module` where company_id = '527'";
				$rs_gst = mysql_query($qry_gst,$db);
				$rowre_gst = mysql_fetch_assoc($rs_gst);
				$before_dis_gst = $rowre_gst['gst_dis'];
				
	 
	 
	 if(isset($_POST['last'])){



   $qrysale="select * from sales where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rssale = mysql_query($qrysale,$db) or die (mysql_error());
       $rowsale = mysql_fetch_array($rssale);
		$blancee = $_POST['price'];





$p_date = $_POST['credit_note_date'];


 $query1="insert into  credit_not  set credit_type = '".$_POST['credit_type_non_refund']."',  invoice_date = '".$_POST['p_date']."' , inwords = '".$_POST['container']."' ,  gst_type = '".$_POST['gst_type']."', credit_note_blance = '".$blancee."' , customer = '".$_POST['userid']."', s_type='".$s_type."',service='".$service."',invoice='".mysql_real_escape_string($_POST['invoice'],$db)."',p_date='".mysql_real_escape_string($p_date,$db)."',due_date='".mysql_real_escape_string($p_date,$db)."',rate='".$rate."',unit='".$unit."',amt='".mysql_real_escape_string($_POST['grandTotalCal'],$db)."',percent='".$tax_prsnt."',samt='".mysql_real_escape_string($_POST['samt'],$db)."',total='".mysql_real_escape_string($_POST['price'],$db)."',od='".mysql_real_escape_string($_POST['price'],$db)."',status='Pending',remark='".mysql_real_escape_string($_POST['remark'],$db)."',description='".mysql_real_escape_string($description,$db)."',inv_dis_pr='".$inv_dis_pr."',inv_dis='".mysql_real_escape_string($_POST['inv_dis'],$db)."',category='".$category."' , company='".$_SESSION['company']."',credit_not_no = '".mysqli_real_escape_string($conn,$_POST['credit_not_no'])."',order_by = '".$_POST['order_by']."'";
$rstrans = mysql_query($query1,$db) or die (mysql_error());
$last_credit_not_id = mysql_insert_id();

$rowNo = 1;
while(isset($_POST["service"."$rowNo"]))
{
  $rowNo++;
}
$rno = $rowNo -1;

$rowdata = "";
$i = 1;  
while($i <= $rno) {

    $before_dis_gst =$_REQUEST['before_dis_gst'];
  $amt=$_POST['unit'.$i]*$_POST['rate'.$i];
        if($before_dis_gst == 'Yes'){
             $dis_amt = $amt*$_POST['dis_prsnt'.$i]/100;  
            $tax_amt = ($amt - $dis_amt) * $_POST['tax_prsnt'.$i]/100; 
        }else{
           $tax_amt = $amt * (float)$_POST['tax_prsnt'] / 100;

            $dis_amt = ($amt + $tax_amt)*$_POST['dis_prsnt'.$i]/100; 
        }






                if($_POST['gst_type'] == "IGST"){

                  $igst_amt = floatval($_POST['total_price'.$i]) *  floatval($_POST['igst'.$i]) / 100;

                }
                  if($_POST['gst_type'] == "(CGST + SGST)"){

                  $cgst_amt = (float)$_POST['total_price'.$i] *  $_POST['cgst'.$i]  / 100;
                  $sgst_amt = (float)$_POST['total_price'.$i] *  $_POST['sgst'.$i]  / 100;

                }


             


 if(1==1)
        {
           
            $qry_sales_pre="insert into credit_not_pre1(credit_not_id,invoice_id,customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "igst,igst_amt, cgst, sgst,sgst_amt,cgst_amt, dis_prsnt,dis_amt,maxid,"
                    . "session_id,company_id,ticket_id)"
                    . "values('".$last_credit_not_id."','".$_GET['id']."','".$rowsale['customer']."','".$_POST['hsn'.$i]."','".$_POST['uom'.$i]."','".$_POST['s_type'.$i]."',"
                    . "'".$_POST['service'.$i]."','".$_POST['category'.$i]."','".$_POST['description'.$i]."',"
                    . "'".$_POST['rate'.$i]."','".$_POST['unit'.$i]."','".$amt."',"
                    . "'".$_POST['igst'.$i]."','".$igst_amt."', '".$_POST['cgst'.$i]."' , '".$_POST['sgst'.$i]."' ,'".$sgst_amt."','".$cgst_amt."' , '".$_POST['dis_prsnt'.$i]."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."','".$_POST['ticket_id'.$i]."')";

            $rs_sales_pre=mysql_query($qry_sales_pre,$db) or die (mysql_error());
            
          // echo $qry_sales_pre;

                    // print_r($_POST);

                    if($_POST['credit_type_refund']){

                            $qryinv_trns="select * from  products_trans  where product='".mysql_real_escape_string($_POST['service'.$i],$db)."'  and company='".$_SESSION['company']."'";
                            // echo $qryinv_trns;
                          $rsinv_trns = mysql_query($qryinv_trns,$db) or die (mysql_error());
                          while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
                                              {
                                                    $unit = $_POST['unit'.$i];
                                                    $unit = $rowinv_trns['balance']+$unit;
                                                    
                                                $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
                                                $rstrans = mysql_query($query,$db) or die (mysql_error());
                                              }
                          }
        }

$i++;

}
       $query1="update  sales set credit_note_total = '".$_POST['price']."',credit_note_blance = '".$blancee."' where sno = '".$_REQUEST['id']."' ";
       $rstrans = mysql_query($query1,$db) or die (mysql_error($db));



  $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
                VALUES ('".$last_credit_not_id."','CN','".$last_credit_not_id."','".$_POST['p_date']."','CN','".trim($_POST['invoice'])."','".$blancee."','0','" . mysql_real_escape_string($_POST['remark'],$db) . "','" . mysql_real_escape_string($_POST['userid'],$db) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
$sqlLedgerRun = mysql_query($sqlLedger,$db) or die(mysql_error());
print '<script>alert("This Credit Note edited successfully"); window.location.href="credit_note.php?p=1";</script>';
exit();


	} 
	
	
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

	 	 					  

	 
	 
	 $qrysale="select * from sales where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rssale = mysql_query($qrysale,$db) or die (mysql_error());
       $rowsale = mysql_fetch_array($rssale);
	 $gst_type=$rowsale['gst_type'];
	 
	 
	 
		
	 
	 

	
	 
	 
	
	 
	  
	 

        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
 
 <script>
function test_skill() {
    var junkVal=document.getElementById('price').value;
    junkVal=Math.floor(junkVal);
    var obStr=new String(junkVal);
    numReversed=obStr.split("");
    actnumber=numReversed.reverse();

    if(Number(junkVal) >=0){
        //do nothing
    }
    else{
        alert('wrong Number cannot be converted');
        return false;
    }
    if(Number(junkVal)==0){
        document.getElementById('container').innerHTML=obStr+''+'Rupees Zero Only';
        return false;
    }
    if(actnumber.length>9){
        alert('Oops!!!! the Number is too big to covertes');
        return false;
    }

    var iWords=["Zero", " One", " Two", " Three", " Four", " Five", " Six", " Seven", " Eight", " Nine"];
    var ePlace=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
    var tensPlace=['dummy', ' Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];

    var iWordsLength=numReversed.length;
    var totalWords="";
    var inWords=new Array();
    var finalWord="";
    j=0;
    for(i=0; i<iWordsLength; i++){
        switch(i)
        {
        case 0:
            if(actnumber[i]==0 || actnumber[i+1]==1 ) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+' Only';
            break;
        case 1:
            tens_complication();
            break;
        case 2:
            if(actnumber[i]==0) {
                inWords[j]='';
            }
            else if(actnumber[i-1]!=0 && actnumber[i-2]!=0) {
                inWords[j]=iWords[actnumber[i]]+' Hundred and';
            }
            else {
                inWords[j]=iWords[actnumber[i]]+' Hundred';
            }
            break;
        case 3:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Thousand";
            }
            break;
        case 4:
            tens_complication();
            break;
        case 5:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Lakh";
            }
            break;
        case 6:
            tens_complication();
            break;
        case 7:
            if(actnumber[i]==0 || actnumber[i+1]==1 ){
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+" Crore";
            break;
        case 8:
            tens_complication();
            break;
        default:
            break;
        }
        j++;
    }

    function tens_complication() {
        if(actnumber[i]==0) {
            inWords[j]='';
        }
        else if(actnumber[i]==1) {
            inWords[j]=ePlace[actnumber[i-1]];
        }
        else {
            inWords[j]=tensPlace[actnumber[i]];
        }
    }
    inWords.reverse();
    for(i=0; i<inWords.length; i++) {
        finalWord+=inWords[i];
    }
    
    finalWord=document.getElementById('currency').value + finalWord;
    
    document.getElementById('container').value=  finalWord;
}
</script>

<script>
function showCategory(str) {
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
                document.getElementById("product").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>	
	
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

                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function showDis(str) {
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
                document.getElementById("acc_nd").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


<script>
function showTax(str) {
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
                document.getElementById("acc_nt").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function add() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
            if (!isNaN(result)) {
                document.getElementById('modal_price').value = result.toFixed(2);
            }
        }
</script>

<script>
function divide() {
        var camount = document.getElementById('modal_price').value;
        var ctax = document.getElementById('tax_prsnt').value;
        var cdiscount = document.getElementById('dis_prsnt').value;
             <?php if($before_dis_gst == 'Yes') {?>
                var discountClaculator = camount*cdiscount/100;  //-- Net discount
                var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
                var totalAmount = (camount -discountClaculator + taxClaculator);
           <?php } else { ?>
                var taxClaculator = camount * ctax/100;  //-- Net Tax  
                var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
                var totalAmount = (camount + taxClaculator) - discountClaculator;
           <?php }?>
            if (!isNaN(totalAmount)) {
                document.getElementById('modal_tprice').value = totalAmount.toFixed(2);
            }
        }
</script>



<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('samt').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) -parseFloat(txtThirdNumberValue);
            if (!isNaN(result)) {
                document.getElementById('price').value = result;
            }
        }
</script>

<script>

function subtract() {
            var first = document.getElementById('amt').value;
            var second = document.getElementById('inv_dis_pr').value;
            var result = first * second/100;
            if (!isNaN(result)) {
                document.getElementById('inv_dis').value = result;
            }
        }

</script>

<style>
.box-header th,td{
	padding:5px;
	
}
.content-header{
	padding-top:15px;
}
td > input{
	text-align:center;
}
.box-header{
	box-shadow:none;
}
@media screen and (max-width:768px){
.blue.btn {
	margin-right:0px;
	
}
.btn{
	margin-right:10px;
}
}

</style>

      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
            <li><a href="sales.php">Manage Sales Invoices</a></li> 
            <li class="active">Edit Credit Note Type</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Edit Credit Note Type</li><?php
}
                
                ?>     
              
              
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Credit Note Type </h1>
		 
        </section>

        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Edit Credit Note
                        </div>
                      </div>
                      <div class="portlet-body form">

                        <div class="row">
                            <div class="col-md-12 table-responsive" style="overflow:auto;">
                                <form role="form" method="post" action="gen_credit_note.php?id=<?php echo $_GET['id'];?>&p=1">
								
								<input type="hidden" name="before_dis_gst" value="<?php echo $before_dis_gst;?>" />
 
													<script>
                                          
                                          // function amountManager(dataPart,rowNo,getText){
                                              // var quantity_total = $("#hsn1"+rowNo).val();

                                              // var quantity = $("#unit"+rowNo).val();
                                              // var rate = $("#rate"+rowNo).val();
                                              // var js_price = $("#js_price"+rowNo).val();


                                              // if(js_price <  rate ){
                                                // alert("Price  cannot be more than RATE !");
                                              // $("#rate"+rowNo).val("");

                                              // }


                                              // if(parseInt(quantity_total) < parseInt(quantity)){
                                                // alert("Sorry cannot be more than  Ordered Qty !. ")
                                               // $("#unit"+rowNo).val("");

                                              // }else{


                                              // var total = quantity*rate;
// console.log(quantity_total,"sss")
                                              // $("#total_price"+rowNo).val(total);}


                                          // }
										  
										  
										  function amountManager(dataPart, rowNo, getText) {

    var quantity_total = Number($("#hsn1"+rowNo).val());
    var quantity       = Number($("#unit"+rowNo).val());
    var rate           = Number($("#rate"+rowNo).val());
    var js_price       = Number($("#js_price"+rowNo).val());

    if(rate > js_price){
        alert("Price cannot be more than RATE!");
        $("#rate"+rowNo).val("");
        return;
    }

    if(quantity > quantity_total){
        alert("Sorry cannot be more than Ordered Qty!");
        $("#unit"+rowNo).val("");
        return;
    }

    var total = quantity * rate;
    $("#total_price"+rowNo).val(total);
}


                                           function overAllGrand ()         //- function to calculate Grand total 
   {
    var rowfinalCounter = 0; 

      var rowfinalCounter = $('#total_length').val()-1; //--Calculatin exact rows after being added
      var start = 1;
      var allTotal = 0;
      var gst=0;
      for(start ; start <= rowfinalCounter; start++)
    {  

      total_price = parseFloat($("#total_price" + start).val());

      if(total_price > 0 ){
      console.log(total_price,"dx");
      
       allTotal += total_price;//parseFloat($("#inv_total" + start).val());

       igst = parseFloat($("#igst" + start).val());
       // gst_type = $("#gst_type").val();
      if(isNaN(igst)){
        
      sgst = parseFloat($("#sgst" + start).val());
      cgst = parseFloat($("#cgst" + start).val());

      igst = sgst+cgst;
      }
      if (isNaN(igst)) {
      igst = parseFloat($("#utgst" + start).val());

      }
      // igst = parseFloat($("#sgst" + start).val());
      pr = parseFloat($("#total_price" + start).val());
 console.log(igst,"ss");
       gst +=  parseFloat(pr * igst / 100 );


    }     

    $("#grandTotalCal").val(allTotal.toFixed(2));
    $("#samt").val(gst.toFixed(2));
    v = gst+allTotal;
    $("#price").val(v.toFixed(2));

  }

   
   }
 
</script>
						
						
 <?php               
 $qry_pre="select * from sales_pre where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";
$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error());

$uom = '';
 
 $qry_uom ="select id,name,company,company_id from pr_uom where company_id='".$_SESSION['company_id']."' order by company";
 
   
$qry_invoice_data="SELECT * FROM invoice WHERE invoice_no='".$rowsale['invoice']."' and invoice_to='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
$rs_invoice_data=  mysql_query($qry_invoice_data,$db);
$row_invoice_data=mysql_fetch_array($rs_invoice_data);
                               							
 $result = mysql_query($qry_uom,$db) or die (mysql_error());
 $uom_id = $row_invoice_data['uom_id'];
 
    while($row_uom = mysql_fetch_assoc($result))
    {   
		$selected = '';
		  if($uom_id == $row_uom['id']){
			$selected = 'selected';
		  }
        $uom.='<option value="'.$row_uom['id'].'" '.$selected.'>'.$row_uom['name'].'</option>'; 
	} 
	
	

echo "<table class='box-header'><tr style='border-bottom:1px solid grey;'>"
. "<th class='box-tools' style='text-align:left;width:25%'>Product/Service</th>"
        . "<th style='text-align:center;width:10%'>Descrip.</th>"
        . "<th style='text-align:center;width:10%'>Tkt ID</th>"
        . "<th style='text-align:center;width:10%'>HSN</th>"
        . "<th style='text-align:center;width:10%'>Ordered Qty.</th>"
        . "<th style='text-align:center;width:10%'>CN Qty.</th>"
        . "<th style='text-align:center;width:10%'>UOM</th>"
        . "<th style='text-align:center;width:10%'>Rate</th>";
        if($rowsale['gst_type'] == 'IGST')
        {
         echo "<th style='text-align:center;width:20%'>IGST %</th>";   
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
          echo "<th style='text-align:center;width:20%'>UTGST %</th>";  
        }
        else{
          echo "<th style='text-align:center;width:10%'>SGST %</th>";  
          echo "<th style='text-align:center;width:10%'>CGST %</th>";  
        }
        

        echo 
        "<th style='text-align:center;width:15%'>Price</th>"
        //. "<th style='text-align:center;width:10%'>Delete</th>"
        . "</tr>";
$x = 1;
while($row_pre=mysql_fetch_array($rs_pre)) 
{
	    $desc = mysql_real_escape_string($row_pre['description']);
		?>
		
		
	<input 
        type="hidden" 
        name="description<?php echo $x; ?>" 
        value="<?php echo $desc; ?>" 
        readonly
    >
	
	<input 
        type="hidden" 
        name="ticket_id<?php echo $x; ?>" 
        value="<?php echo $row_pre['ticket_id']; ?>" 
        readonly
    >
	

	
	<?php
	
	
echo "<tr style='border-bottom:1px solid grey;'>"
    . "<td style='text-align:left;'>
	<input name='service".$x."' readonly readonly value=".$row_pre['service']." ></td>"
    . "<td style='text-align:left;'><span class='btn btn-box-tool' data-toggle='tooltip'  data-widget='chat-pane-toggle' title='".mysql_real_escape_string($row_pre['description'],$db)."'>View</span></td>"
	?>
	<td><?php echo $row_pre['ticket_id']?></td>
	<?php
    echo "<td style='text-align:left;'><input  name='hsn".$x."' readonly value=".$row_pre['hsn']." ></td>"
    . "<td style='text-align:left;'><input  name='hsn1".$x."' id='hsn1".$x."' readonly value=".$row_pre['unit']." ></td>";
      
        ?>
          <td>
                                          <input class="order_list no-border-radius" type="number" step=".1" onkeyup="amountManager(this.value, <?php echo  $x; ?> , 'quantity'),overAllGrand(),test_skill()"  id="unit<?php echo $x; ?>" value="0"  name="unit<?php echo $x; ?>" style="width:70px;" required placeholder="Quantity"/>
                                        </td>


                              
        <?php
       echo   "<td style='text-align:center;'><input name='uom".$x."' readonly value=".$row_pre['uom']." ></input></td>";
       echo   "<input type='hidden' id='js_price".$x."' readonly value=".$row_pre['rate']." ></input>";

        ?>

         <td>
                                          <!--<input class="order_list no-border-radius" type="number" step="1" onkeyup="amountManager(this.value, <?php echo  $x; ?> , 'rate'),overAllGrand()"  value="<?php echo $row_pre['rate']; ?>" id="rate<?php echo $x; ?>" value="0"  name="rate<?php echo $x; ?>" style="width:70px;" required placeholder="Quantity"/>-->
										  
										  <input class="order_list no-border-radius"
       type="number"
       step="any"
       onchange="amountManager(this.value, <?php echo $x; ?> , 'rate'); overAllGrand();"
       value="<?php echo $row_pre['rate']; ?>"
       id="rate<?php echo $x; ?>"
       name="rate<?php echo $x; ?>"
       style="width:70px;"
       required
       placeholder="Quantity"/>


                                        </td>

        <?php
        
        if($rowsale['gst_type'] == 'IGST')
        {
          echo "<td style='text-align:center;'><input name='igst".$x."' id='igst".$x."' readonly value=".$row_pre['igst']." ></td>";
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
           echo "<td style='text-align:center;'><input name='utgst".$x."' id='utgst".$x."'  value=".$row_pre['utgst']." ></td>";
        }
        else{
         echo "<td style='text-align:center;'><input name='sgst".$x."'  id='sgst".$x."' value=".$row_pre['sgst']." ></td>"; 
         echo "<td style='text-align:center;'><input name='cgst".$x."' id='cgst".$x."'  value=".$row_pre['cgst']." ></td>"; 
        }
        
        echo 
        // "<td style='text-align:center;'><input name='dis_prsnt".$x."' readonly  value=".$row_pre['dis_prsnt']." ></td>" .       
        "<td style='text-align:center;'><input type='number' readonly name='total_price".$x."' id='total_price".$x."'    ></td>"        
        ."<td><input type='hidden' name='userid' value='".mysql_real_escape_string($rowsale['customer'],$db)."'>"
        . "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." />"
        . "<input type='hidden' name='id' value=".$_REQUEST['id'].">"
       
        . "</td>"
        . "</tr>";
        $x++;


}


?>
<input type="hidden" id="total_length" value="<?php echo $x ?>" name="">
</table> 
                            </div>
                        </div>
						<!-- BEGIN FORM-->
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <input type="hidden" name="gst_type" value="<?php echo $rowsale['gst_type'] ?>">
                                  <label class="control-label">Customer Name</label>
                                  <input type="text" name="userid" id="userid" class="form-control" placeholder="Customer Name" readonly="true" value="<?php echo $rowsale['customer']; ?>" >
                                    <input type="hidden" name="id" id="id" class="form-control"  value="<?php echo $_REQUEST['id']; ?>">
                                </div>
                              </div>
                                 <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "";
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
                    document.getElementById("invoice_check").innerHTML = xmlhttp.responseText;
                  }
              }
              xmlhttp.open("GET","invoice_check.php?q="+str,true);
              xmlhttp.send();
          }
      }
         </script>
                              <!--/span-->
                              		
                              <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "";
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
                    document.getElementById("invoice_check").innerHTML = xmlhttp.responseText;
                  }
              }
              xmlhttp.open("GET","invoice_check.php?q="+str,true);
              xmlhttp.send();
          }
      }
         </script>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Invoice No (<span id="invoice_check"></span>)</label>
                                  <input type="text" name="invoice" class="form-control" id="inv_no" onkeyup="checkInvoice(this.value)" value="<?php echo $rowsale['invoice']; ?>"  >
                                  <input type="hidden" name="old_invoice" value="<?php echo $rowsale['invoice']; ?>">
                                  
                                  <input type="hidden" name="order_no" value="<?php echo $row_invoice_data['purchase_no']; ?>">	
                                   </div>
                                </div>
								
								 <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Order By</label>
								<input type="text" name="order_by" class="form-control" value="<?php echo $row_invoice_data['order_by']; ?>" readonly>
								 </div>
                                </div>
								
								 <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Credit Note No.</label>
                                     <input type="text"  class="form-control" id="credit_note_no" name="credit_not_no" required>
									  <span id="cn_msg"></span>
                                  </div>
                                </div>
								
									 <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Credit Note Date</label>
                                     <input type="date" id="" class="form-control" name="credit_note_date" value = "<?php echo date('Y-m-d')?>">
                                  </div>
                                </div>
								
								
                                <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Invoice Date</label>
                                     <input type="text" id="p_date" class="form-control" name="p_date"  value="<?php echo $rowsale['p_date']; ?>"   >
                                  </div>
                                </div>
								
								
								<input type="hidden" name="e_cc"   value="<?php echo $row_invoice_data['e_cc']; ?>" >
                                 <input type="hidden" name="invoice_type" value="<?php echo $row_invoice_data['invoice_type']; ?>" >
								 
								 
                               <!-- <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">CN Date</label>
                                     <input type="text" id="e_date" class="form-control" name="e_date" value="<?php echo $rowsale['due_date']; ?>" >
                                 
                                <?php
                                    $qry_amt="select sum(amt) as amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";

                                    $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error());
                                    $row_amt=mysql_fetch_array($rs_amt);
                                    $total_amt=$row_amt['amt'];
                                ?>
                                 
                                </div>
                              </div>-->




                              <!--/span--> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label>Price</label>
                                  <input type="text" name="grandTotalCal" id="grandTotalCal" class="form-control" readonly="true" placeholder="Price" value="<?php echo $total_amt; ?>" >
                                </div>
                              </div>
<?php
 $qry_dis_amt="select sum(dis_amt) as dis_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";
 $rs_dis_amt=mysql_query($qry_dis_amt,$db) or die(mysqli_error($db));
 $row_dis_amt=mysql_fetch_array($rs_dis_amt);
 $total_dis_amt=$row_dis_amt['dis_amt'];
?>    
							  <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Discount Amount</label>
                                  <input type="text" name="inv_dis" id="inv_dis" class="form-control" value="<?php echo $total_dis_amt; ?>" readonly="true" placeholder="Discount Amount" >
                                </div>
                              </div>
                              <!--/span-->
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label><?php echo $gst_type; ?> </label>
                                <?php
                                if($gst_type == 'IGST')


                                {
                                   $qry_tax_amt="select sum(igst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";  
                                }
                                elseif($gst_type == 'UTGST'){
                                   $qry_tax_amt="select sum(utgst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";  
                                }
                                else{
                                   $qry_tax_amt="select sum(cgst_amt)+sum(sgst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'],$db)."'";  
                                }
                                   
                                    $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error());
                                    $row_tax_amt=mysql_fetch_array($rs_tax_amt);
                                    $total_tax_amt=$row_tax_amt['tax_amt'];
                                   ?>  
							<input type="text" name="samt" id="samt" class="form-control" value="<?php echo $total_tax_amt; ?>" readonly="true" placeholder="GST" >
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Price</label>
                    <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $total_amt+$total_tax_amt-$total_dis_amt; ?>" placeholder="Total Price" >
			    	<input type='hidden' name='currency' id='currency' value="<?php echo $currency; ?>">
                              </div>
                            </div>
                             
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Amount in Words:</label>
                                <input type="text" name="container" id="container" class="form-control" readonly="true"  placeholder="Amount in Words">
                              </div>
                            </div> 
                         
				
						
							<div class="col-md-3">
                              <div class="form-group">
                                <label>Credit Type:</label>

                                <select name="credit_type_non_refund" class="form-control">
                                  <option selected disabled>Select Credit Type</option>
                                  <option value="Sales Return">Sales Return</option>
                                  <option value="Post-sales discount">Post-sales discount</option>
                                </select>

                               
                              </div>
                            </div>	
                            <div class="col-md-12"></div>	
                           
							
                            </div>
                            <div class="form-actions right" style="text-align:right;">
                                <!--<button type="submit" name="submit" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Save Changes</button>-->
                                <button type="submit" id="submit_btn" name="last" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Update Changes</button>
                                <button type="reset" class="btn default no-border-radius">Reset</button>
                             
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
 							
<!-- Modal Ends -->
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
<script>
$('#p_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#p_date').datepick();
$('#e_date').datepick();
</script> 
 <script>
//$(function() {
//$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});  
//$('#e_date').datepick();  
//});
test_skill();
function get_hsn(obj)
{
   var pat = $(obj).val();
    var pat2 = '#hsn_'+$(obj).data('id');
   var pat3 = '#uom_'+$(obj).data('id');
    $.post('get_hsn.php', {id:pat}, function(result){            
             $(pat2).val(result.hsn);
            $(pat3).val(result.uom);
            
        });
}


$(document).ready(function(){

    $("#credit_note_no").on("keyup", function(){
        var cn_no = $(this).val();
        if(cn_no != ''){
            $.ajax({
                url: "check_credit_note.php",
                method: "POST",
                data: {credit_not_no: cn_no},
                success: function(response){
                    response = response.trim();

                    if(response === 'exists'){
                        $("#cn_msg").html("<span style='color:red'>This CN No already exists!</span>");
                        
                        $("#submit_btn").prop("disabled", true);

                    } else {
                        $("#cn_msg").html("<span style='color:green'>Available</span>");

                        $("#submit_btn").prop("disabled", false);
                    }
                }
            });
        } else {
            $("#cn_msg").html("");
            $("#submit_btn").prop("disabled", false);
        }
    });

});
</script> 
<?php
} //end of check login if condition
?>