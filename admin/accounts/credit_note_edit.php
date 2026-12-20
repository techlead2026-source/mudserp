<!DOCTYPE html>
<?php

include_once('chklogin.php');
     if ($val==1)
     {
		 // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
		 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);    

$qry_gst = "SELECT * FROM `select_module` where company_id = '527'";
				$rs_gst = mysql_query($qry_gst,$db);
				$rowre_gst = mysql_fetch_assoc($rs_gst);
				$before_dis_gst = $rowre_gst['gst_dis'];
				
				
	 if(isset($_POST['last'])){




$query1="update  credit_not set credit_type = '".$_POST['credit_type_non_refund']."', inwords = '".$_POST['container']."' , amt='".mysql_real_escape_string($_POST['amt'])."',percent='".$tax_prsnt."',samt='".mysql_real_escape_string($_POST['samt'])."',total='".mysql_real_escape_string($_POST['price'])."',od='".mysql_real_escape_string($_POST['price'])."',order_by = '".$_POST['order_by']."',
remark = '".mysql_real_escape_string($_POST['remark'])."',credit_not_no = '".mysqli_real_escape_string($conn,$_POST['credit_not_no'])."',p_date = '".$_POST['credit_note_date']."' where sno = '".$_GET['id']."'  ";
    $rstrans = mysql_query($query1) or die (mysql_error());


$rowNo = 1;
while(isset($_POST["service"."$rowNo"]))
{
  $rowNo++;
}

$rno = $rowNo -1; //--- Updating row No
$rowdata = "";
$i = 1;       //-- intializing 
while($i <= $rno) {
  $before_dis_gst =$_REQUEST['before_dis_gst'];
  $amt=$_POST['unit'.$i]*$_POST['rate'.$i];
        if($before_dis_gst == 'Yes'){
             $dis_amt = $amt*$_POST['dis_prsnt'.$i]/100;  
            $tax_amt = ($amt - $dis_amt) * $_POST['tax_prsnt'.$i]/100; 
        }else{
            $tax_amt = floatval($amt) * floatval($_POST['tax_prsnt'])/100; 
            $dis_amt = ($amt + $tax_amt)*$_POST['dis_prsnt'.$i]/100; 
        }


  // echo "fds";
// print_r($_POST);

 // if($rowsale['gst_type'] == 'IGST')


             $qrysale="select * from credit_not_pre1 where sno='".$_POST['credit_not_pre1_id'.$i]."' ";
      $rssale = mysql_query($qrysale) or die (mysql_error($db));
       $rowsale = mysql_fetch_array($rssale);


     if($_POST['gst_type'] == "IGST"){

                  $igst_amt = $_POST['total_price'.$i] *  $_POST['igst'.$i] / 100;

                         $query1="update  credit_not_pre1 set unit = '".$_POST['unit'.$i]."' , igst_amt = '".$igst_amt."' where sno = '".$_POST['credit_not_pre1_id'.$i]."' ";
                         
                }else{
                         $query1="update  credit_not_pre1 set unit = '".$_POST['unit'.$i]."' where sno = '".$_POST['credit_not_pre1_id'.$i]."' ";

                }
    
       $rstrans = mysql_query($query1) or die (mysql_error($db));


          

$i++;

}

           print'<script>alert ("This Credit Note edited successfully");window.location="credit_note_edit.php?id='.$_GET['id'].'&p=1"</script>';  



	} 
	

	 
	 
	 // $qrysale="select * from sales where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      // $rssale = mysql_query($qrysale,$db) or die (mysql_error($db));
       // $rowsale = mysql_fetch_array($rssale);
	 
	 // $gst_type=$rowsale['gst_type'];
	 

                



           $qrysale="select * from credit_not where sno='".$_GET['id']."' ";
      $rssale = mysql_query($qrysale) or die (mysql_error());
       $rowsale = mysql_fetch_array($rssale);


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
//            document.getElementById("service").innerHTML = xmlhttp.responseText;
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
//            var txtFirstNumberValue = document.getElementById('modal_price').value;
//            var txtSecondNumberValue = document.getElementById('tax_prsnt').value;
//            var txtThirdNumberValue = document.getElementById('dis_prsnt').value;
             <?php if($before_dis_gst == 'Yes') {?>
                var discountClaculator = camount*cdiscount/100;  //-- Net discount
                var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
                var totalAmount = (camount -discountClaculator + taxClaculator);
           <?php } else { ?>
                var taxClaculator = camount * ctax/100;  //-- Net Tax  
                var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
                var totalAmount = (camount + taxClaculator) - discountClaculator;
           <?php }?>
//            var result = parseFloat(txtFirstNumberValue) + (parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue)/100) - + (parseFloat(txtFirstNumberValue) * parseFloat(txtThirdNumberValue)/100);
            if (!isNaN(totalAmount)) {
                document.getElementById('modal_tprice').value = totalAmount.toFixed(2);
            }
        }
</script>

<!--	<script>
function multiply() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = txtFirstNumberValue * txtSecondNumberValue;
            if (!isNaN(result)) {
                document.getElementById('amt').value = parseInt(result);
				document.getElementById('remark').value = '';
            }
        }
</script>
-->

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
@media screen and (max-width:768px){
.blue.btn {
	margin-right:0px;
	
}
.btn{
	margin-right:10px;
}
}

</style>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
            <li><a href="sales.php">Manage Sales Invoices</a></li> 
            <li class="active">Edit Credit Note</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Edit Credit Note</li><?php
}
                
                ?>     
              
              
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Credit Note</h1>
		  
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
                            <div class="col-md-12">
                                <form role="form" method="post" action="credit_note_edit.php?id=<?php echo $_GET['id'];?>&p=1">
								
								<input type="hidden" name="before_dis_gst" value="<?php echo $before_dis_gst;?>" />
		
															
							    <script>
                                          
                                          function amountManager(dataPart,rowNo,getText){
											  
                                              var quantity = $("#unit"+rowNo).val();
                                              var rate = $("#rate"+rowNo).val();
	
                                              var total = quantity*rate;

                                              $("#total_price"+rowNo).val(total);


                                          }

                                           function overAllGrand ($db)         //- function to calculate Grand total 
   {
    var rowfinalCounter = 0; 

      var rowfinalCounter = $('#total_length').val()-1; //--Calculatin exact rows after being added

      var start = 1;
      var allTotal = 0;
      var gst=0;
      for(start ; start <= rowfinalCounter; start++)
    {  
      total_price = parseFloat($("#total_price" + start).val());
      
      console.log(total_price,"s")
       allTotal += total_price;//parseFloat($("#inv_total" + start).val());

      igst = parseFloat($("#igst" + start).val());
      if(igst == ""){
        
      sgst = parseFloat($("#sgst" + start).val());
      cgst = parseFloat($("#cgst" + start).val());

      igst = sgst+cgst;
      }
      pr = parseFloat($("#total_price" + start).val());
 console.log(igst,"fds");
       gst +=  parseFloat(pr * igst / 100 );


    }     

    $("#amt").val(allTotal.toFixed(2));
    $("#samt").val(gst.toFixed(2));
    v = gst+allTotal;
    $("#price").val(v.toFixed(2));

   
   }
 
                                        </script>
						
 <?php               
 
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".$rowsale['customer']."'";
$qry_pre="select * from credit_not_pre1 where credit_not_id='".$_GET['id']."'  ";

// echo $qry_pre;
$rs_pre=mysql_query($qry_pre) or die(mysql_error());


/* Fetch UOM  */
$uom = '';
 
 // $qry_uom ="select id,name,company,company_id from pr_uom where company_id='".$_SESSION['company_id']."' order by company";
 
   
/*
 * select data from invoice table
 */
// $qry_invoice_data="SELECT * FROM invoice WHERE invoice_no='".$rowsale['invoice']."' and invoice_to='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
// $rs_invoice_data=  mysqli_query($db,$qry_invoice_data);
// $row_invoice_data=mysqli_fetch_array($rs_invoice_data);
                                							
 // $result = mysqli_query($db,$rs_pre) or die (mysqli_error($db));

 // print_r($row_uom = mysqli_fetch_assoc($rs_pre));
 // $uom_id = $row_invoice_data['uom_id'];
 
    // while($row_uom = mysqli_fetch_assoc($result))
    // {   

		// $selected = []; 
		  // if($uom_id == $row_uom['id']){
			// $selected = 'selected';
		  // }
        // $uom='<option value="'.$row_uom['id'].'" '.$selected.'>'.$row_uom['name'].'</option>'; 
	// } 
	


echo "<table class='box-header' style='overflow:auto;'><tr style='border-bottom:1px solid grey;'>"
. "<th class='box-tools' style='text-align:center;width:25%'>Product/Service</th>"
        . "<th style='text-align:center;width:10%'>Descrip.</th>"
		. "<th style='text-align:center;width:10%'>Tkt ID</th>"
        . "<th style='text-align:center;width:10%'>HSN</th>"
        . "<th style='text-align:center;width:10%'>Qty.</th>"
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
        // "<th style='text-align:center;width:10%'>Disc.%</th>".
        "<th style='text-align:center;width:15%'>Price</th>"
       // . "<th style='text-align:center;width:10%'>Delete</th>"
        . "</tr>";
$x = 1;
while($row_pre=mysql_fetch_array($rs_pre))
{


  // print_r($row_pre);

echo "<tr style='border-bottom:1px solid grey;'>"
//echo "<form method='post' action='sales_e.php'><tr style='border-bottom:1px solid grey;'>"
    . "<td style='text-align:center;'><input name='service".$x."' readonly readonly value=".$row_pre['service']." ></td>"
    . "<td style='text-align:center;'><span class='btn btn-box-tool' data-toggle='tooltip'  data-widget='chat-pane-toggle' title='".mysql_real_escape_string($row_pre['description'])."'>View</span></td>"
	
	?>
	
	<td><?php echo $row_pre['ticket_id']?></td>
	<?php
    echo "<td style='text-align:center;'><input  name='hsn".$x."' readonly value=".$row_pre['hsn']." ></td>";
      
        ?>
          <td>
                                          <input class="order_list no-border-radius" type="number" step=".1" onkeyup="amountManager(this.value, <?php echo  $x; ?> , 'quantity'),overAllGrand(),test_skill()"  id="unit<?php echo $x; ?>" value="<?php echo $row_pre['unit'] ?>"  min="1" name="unit<?php echo $x; ?>" style="width:70px;" required placeholder="Quantity"/>
                                        </td>


                              
        <?php
       echo   "<td style='text-align:center;'><input name='uom".$x."' readonly value=".$row_pre['uom']." ></input></td>"
        . "<td style='text-align:center;'><input name='rate".$x."' id='rate".$x."' readonly value=".$row_pre['rate']." ></input></td>";
        // . "<td style='text-align:center;'>".$row_pre['uom']."</td>"
        // . "<td style='text-align:center;'>".$row_pre['rate']."</td>";
    
  
        // echo  "<td style='text-align:center;'><input name='amt".$x."'  value=".$row_pre['amt']." ></input></td>";
        if($rowsale['gst_type'] == 'IGST')
        {
          echo "<td style='text-align:center;'><input name='igst".$x."' id='igst".$x."' readonly value=".$row_pre['igst']." ></td>";
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
           echo "<td style='text-align:center;'><input name='utgst".$x."' id='utgst".$x."'  value=".$row_pre['utgst']." ></td>";
        }
        else{
         echo "<td style='text-align:center;'><input name='sgst".$x."' id='sgst".$x."'  value=".$row_pre['sgst']." ></td>"; 
         echo "<td style='text-align:center;'><input name='cgst".$x."'  id='cgst".$x."' value=".$row_pre['cgst']." ></td>"; 
        }
        
        echo 
        // "<td style='text-align:center;'><input name='dis_prsnt".$x."' readonly  value=".$row_pre['dis_prsnt']." ></td>" .       
        "<td style='text-align:center;'><input type='number' name='total_price".$x."' id='total_price".$x."' value='".$row_pre['unit']*$row_pre['rate']."' readonly  ></td>"        
        ."<td><input type='hidden' name='userid' value='".mysql_real_escape_string($rowsale['customer'])."'>"
        ."<td><input type='hidden' name='credit_not_pre1_id".$x."' value='".mysql_real_escape_string($row_pre['sno'])."'>"
        . "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." />"
        . "<input type='hidden' name='id' value=".$_REQUEST['id'].">"
       
        . "</td>"
        . "</tr>";
        $x++;


}

?>
<input type="hidden" id="total_length" value="<?php echo $x ?>" name="">
                                  <input type="hidden" name="gst_type" value="<?php echo $rowsale['gst_type'] ?>">


</table> 
                            </div>
                        </div>
						<!-- BEGIN FORM-->
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">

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
                                  <input readonly type="text" name="invoice" class="form-control" id="inv_no" onkeyup="checkInvoice(this.value)" value="<?php echo $rowsale['invoice']; ?>"  >
                                  <input type="hidden" name="old_invoice" value="<?php echo $rowsale['invoice']; ?>">
                                  <input type="hidden" name="order_no" value="<?php echo $row_invoice_data['purchase_no']; ?>">	
                                   </div>
                                </div>
								
								 <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Order By</label>
								<input type="text" name="order_by" class="form-control" value="<?php echo $rowsale['order_by']; ?>">
								 </div>
                                </div>
								
								<div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Credit Note No.</label>
                                     <input type="text" class="form-control" name="credit_not_no" id="credit_note_no" value="<?php echo $rowsale['credit_not_no']; ?>" required>
									  <span id="cn_msg"></span>
                                  </div>
                                </div>
								
										 <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Credit Note Date</label>
                                     <input type="date" id="" class="form-control" name="credit_note_date" value = "<?php echo $rowsale['p_date']; ?>">
                                  </div>
                                </div>
								
								
                                <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Invoice Date</label>
                                     <input type="text" readonly="" id="p_date" class="form-control" name="p_date"  value="<?php echo $rowsale['invoice_date']; ?>"   >
                                  </div>
                                </div>
								
								 <input type="hidden" name="e_cc"   value="<?php echo $row_invoice_data['e_cc']; ?>" >
                                 <input type="hidden" name="invoice_type" value="<?php echo $row_invoice_data['invoice_type']; ?>" >
								 
								 
                               <!-- <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Due Date</label>
                                     <input type="text" readonly id="e_date" class="form-control" name="e_date" value="<?php echo $rowsale['due_date']; ?>" >
                                
                                </div>
                              </div>-->
                              <!--/span--> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label>Price</label>
                                  <input type="text" name="amt" id="amt" class="form-control" readonly="true" placeholder="Price" value="<?php echo $rowsale['amt']; ?>" >
                                </div>
                              </div>

						
                              <!--/span-->
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label><?php echo $rowsale['gst_type']; ?> </label>
                               
							<input type="text" name="samt" id="samt" class="form-control" value="<?php echo $rowsale['samt']; ?>" readonly="true" placeholder="GST" >
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Price</label>
                    <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $rowsale['od']; ?>" placeholder="Total Price" >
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
                                  <option value="Sales Return" <?php if($rowsale['credit_type'] == 'Sales Return'){echo 'selected';}?>>Sales Return</option>
                                  <option value="Post-sales discount" <?php if($rowsale['credit_type'] == 'Post-sales discount'){echo 'selected';}?>>Post-sales discount</option> 
                                </select>

                               
                              </div>
                            </div>	
                         
							<div class="col-md-3" hidden=""> 
                              <div class="form-group">
                                <label class="control-label">UOM.</label>
                                 <select class="form-control" name="uom_id" style="width:150px; height:30px"> 
								 <option value="">Select UOM</option><?php echo $uom; ?></select>
                              </div>
                            </div>
							
							<div class="col-md-3"> 
                              <div class="form-group" hidden="">
                                <label class="control-label">Motor Vehicle Detail.
								<?php echo $row_invoice_data['vehicle_no']; ?>
								</label>
                                <input name="vehicle_no" id="vehicle_no" class="form-control no-border-radius" placeholder="" type="text" maxlength ="100" value ="<?php echo isset($row_invoice_data['vehicle_no'])? $row_invoice_data['vehicle_no']: ''; ?>">
                              </div>
                            </div>
							
							<div class="col-md-6">
                              <div class="form-group">
                                <label>Remarks:</label>
                                <input type="text" name="remark" class="form-control" value="<?php echo $rowsale['remark']; ?>" >
                              </div>
                            </div>	
                            <div class="col-md-12"></div>	
                          <!--   <div class="col-md-6">
                              <div class="form-group">
                                <label>Enter Shipping Address(If Applicable):</label>
                                <textarea class="form-control" name="shipped_to" rows="10" style="color:grey;"><?php echo $row_invoice_data['shipped_to']; ?></textarea>
                              </div>
                            </div>					 -->
							
                            </div>
                            <div class="form-actions right" style="text-align:right;">
                                <!--<button type="submit" name="submit" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Save Changes</button>-->
                                <button type="submit" name="last" id = "submit_btn" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Update Changes</button>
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