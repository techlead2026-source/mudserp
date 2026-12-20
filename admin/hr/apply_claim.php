<?php
include_once('chklogin.php');


     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Reimbursement/Apply Claim Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
     //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================//
  
    $msg = "";
    if(isset($_POST['apply_claim']))
    {
    	$rowNo = 1;
		while(isset($_POST["source"."$rowNo"])) {	$rowNo++; }
		$rno = $rowNo -1; //--- Updating row No

		$insertStr = "";
		$i = 1;				//-- intializing 
		while($i <= $rno)	//-- Condition
		{    //---	id empname empcode particulars descrip  date  amount company
        	$dateCol = "e_date"."$i" ;
        	$var     = $_POST[$dateCol];
        	$dateArr = explode('/', $var);
        	$dateNew = $dateArr[2]."-".$dateArr[0]."-".$dateArr[1];
        	
        	$particularsS = "sourcet"."$i" ;
			$descripS     = "claim_description"."$i" ;
        	$amountS      = "claim_total"."$i" ;

			if($i == $rno){
            	$insertStr .= "('".$_POST['uid']."', '".$_POST['ee']."', '".$_POST[$particularsS]."', '".$_POST[$descripS]."', '".$dateNew."', '".$_POST[$amountS]."', '".$_SESSION['company']."') ";
            }else{
            	$insertStr .= "('".$_POST['uid']."', '".$_POST['ee']."', '".$_POST[$particularsS]."', '".$_POST[$descripS]."', '".$dateNew."', '".$_POST[$amountS]."', '".$_SESSION['company']."'), ";
            }
            $i++;
		}

		$claimQry ="INSERT INTO claim_trans (`empname`, `empcode`, `particulars`, `descrip`, `date`, `amount`, `company`) VALUES ".$insertStr;
    	//echo $claimQry;die();
        $rs_sales_pre=mysql_query($claimQry, $db) or die (mysql_error($db));
   		$msg = "true";
    }
    //-- ******************* End : Apply Claim Form Submitting *************** --
    $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $employee='';
	  $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
	  
	if (isset($_POST['submit']))
	{
		$qryemp="select * from employee where name='".$_POST['empname']."' and p_type='Internal' and company='".$_SESSION['company']."'";
		$rsemp = mysql_query($qryemp, $db) or die (mysql_error($db));
		$rowemp = mysql_fetch_assoc($rsemp);
	} 
           
	if (isset($_POST['submit_user']))
	{
		$qrysal="select * from claim where company='".$_SESSION['company']."'";
		$rssal = mysql_query($qrysal, $db) or die (mysql_error($db));
		$rowsal = mysql_fetch_assoc($rssal);


		$query1="insert into claim (empname,empcode,particulars,descrip,datetime,amount,company) values ('".mysql_real_escape_string($_POST['empname'])."','".mysql_real_escape_string($_POST['empcode'])."',
		'".mysql_real_escape_string($_POST['particulars'])."' ,'".mysql_real_escape_string($_POST['descrip'])."' ,'".mysql_real_escape_string($_POST['datetime'])."','".mysql_real_escape_string($_POST['amount'])."','".$_SESSION['company']."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));  
	}
     
     
	//########################### Particulars List : N.K.BHARTI ###########################
	$prtQry = "select DISTINCT particulars FROM `claim_trans` where company='".$_SESSION['company']."' ORDER BY particulars DESC ";
	$prtRes = mysql_query($prtQry, $db) or die (mysql_error($db));
	$particulars = "";
	while($resRow = mysql_fetch_assoc($prtRes)){
		 $particulars .= "<option value='".$resRow['particulars']."' >".$resRow['particulars']."</option>";
	}
     
    
     
   ?>  
<html>
<head>
	<title>Goodpickborg | Reimbursment - Apply Claim</title>
</head>
     
<body>
   
    
 	<!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">     <!-- ###########Whole content Div -->
    	<!-- #### START : BREADCRUMB #### -->
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Human Resource</a></li>
            <li class="active">Reimbursement</li>
          </ol>
        </section>
        <!-- #### START : BREADCRUMB #### -->
        <section class="content-header">
          <h1>Apply Claim</h1>
			<?php 
				if(isset($msg)){
					if(!empty($msg)){
						echo "<div id='claim-alert' class='alert alert-success pull-right'>Claims have been updated successfully !</div>";
					}
				}
			?>
        </section>
   
   
   		<section class="tab-info">
            <div class="container-fluid">
            <div class="row">          
            	<div id="home" class="tab-pane fade in active">
            		<div class="col-md-12 col-sm-12 col-xs-12">
              			<div class="portlet box yellow">
                			<div class="portlet-title">
                  				<div class="caption">
                                <i class="fa fa-gift"></i>Apply Claim 
                                
                   				</div>
                   			</div>  <!-- ###########Portlet Title -->
              
                		<div class="portlet-body form">
              				<!-- ###########BEGIN FORM -->
                      		<form method="post" id="claim" action="apply_claim.php?p=1" class="horizontal-form">
                      			<div class="form-body">
                            		<div class="row form-inline" style="padding-left:15px !important;">
                              			
                                			<div class="form-group">
                                				<label>Employee Name</label>
                                				<select name="empname" id="empname" class="form-control no-border-radius" onchange="getParticipant(this.value)" required><option value="">-- Select Employee Name --</option><?php echo $employee ?></select>
                         					</div>
                              				
                                			<div class="form-group">   
												<label>Employee Userid</label>
												<input type="text" name="userid" id="userid" class="form-control no-border-radius" disabled placeholder="Employee Name" value="<?php echo $rowemp['name']; ?>" required>
												<input type="hidden" name="uid" id="uid" class="form-control no-border-radius"  placeholder="Employee Name" value="<?php echo $rowemp['name']; ?>" >
			    							</div>                              
                            			
                              		
                                			<div class="form-group">
												<label>Employee Code</label>                                                               
			    								<input type="text" name="ecode" id="ecode" class="form-control no-border-radius" disabled placeholder="Employee Code" value="<?php echo $rowemp['eid']; ?>" required>
			    								<input type="hidden" name="ee" id="ee" class="form-control no-border-radius"  placeholder="Employee Code" value="<?php echo $rowemp['eid']; ?>" >
			    							</div>                              
                            										
                   					</div>    <!--/row-->
      
				         			<!-- ###########Reimbursement Details Starts -->  
				                    <h3 class="form-section">Reimbursement Details<span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>
				                        <div class="row">
				                            <div class="col-md-12 col-sm-12 col-xs-12">
				                              <!--table starts-->
				                              <div class="portlet box yellow" style="border-top:1px solid">
				                                <div class="portlet-body" style="display: block;">
				                                  <div class="table-scrollable mar-zero">
				                                    <table id="addedRows" class="table allclaims">
				                                        <thead class="portlet-title">
					                                        <tr>
					                                          <th width="5%">S.No.</th>
					                                          <th width="21%">Particulars</th>
					                                          <th width="30%">Description</th>                                          
					                                          <th width="15%">Date</th>
					                                          <th width="24%">Amount</th>
					   										  <th width="3%"></th>
					                                        </tr>
				                                        </thead>
				                                     
				                                    	<tbody>
				                                        	<tr class="jqte-test">
				                                        		<td>1</td>
				                                        		<td>      
                                                                <select class="form-control no-border-radius reimClaim demo-default selectizeGem" name="source1" id="source1" placeholader="Select/Add particular" value="initialValue" onchange="setSelectizeVal('1')">
					<option value="" >Select/Add particular</option>
                                                                	<?= $particulars; ?>
                                                                </select>
                                                                <input type="text" id="sourcet1" name="sourcet1" value="" style="height: 1px;width: 1px;position: absolute; margin-left: 3px;margin-top: -8px;" required />
				                                        		<td>
				                                          			<textarea class="form-control no-border-radius reimClaim" id="claim_description1" name="claim_description1" required placeholder="Write Description" style="height:35px;" ></textarea>
				                                        		</td>
				                                        
				                                  				<td>
				                                 					<input type="text" name="e_date1" id="e_date1" class="form-control reimClaim datetimepicker" value="<?= date('m/d/Y'); ?>" placeholder="Select Date" required>
				                                        		</td>
				                                  				<td>
				                                          			<input class="form-control no-border-radius reimClaim" type="number" step=".001"  id="claim_total1"  value="0" min="1" name="claim_total1" onkeyup="overAllGrand(),test_skill()" required />
						                                        </td>
																<td>&nbsp;</td>
				                                        	</tr>
		                                                </tbody>
						                                <tbody>
					                                        <tr>
					                                          <td  colspan="4">
                                                              	<div style="position:relative;">
                                                               	 <div class="left" style="width:24%;display:inline-block;"><b>Total Amount in Words : </b></div>
                                                                 <div class="right" style="width: 75%;display:inline-block;"> <input type="text" style="width:100%;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly /></div>
                                                              	</div>
					                                          </td>
					                                          <td colspan="2"> 
					                                               
                                                              	<div style="position:relative;">
                                                               	 <div class="left" style="width:35%;display:inline-block;"><b>Total in INR : </b></div>
                                                                 <div class="right" style="width: 62%;display:inline-block;"> <input type="text" style="main-height:25px;height:100%; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly /></div>
                                                              	</div>
					                                          </td>
					                                        </tr>
					                                    </tbody>
				                               
				                           			</table>   
				                                </div>
				                            </div>
				                          
				                              </div>
				                   
				                                
				                                </div>
				                        </div>
				                         
				             			<div class="form-actions">
											<div class="row">
												<div class="col-md-12" style="text-align:right;">
													<button type="submit" id="apply_claim" name="apply_claim" class="btn btn-primary blue no-border-radius" value="delete">Submit Form</button>
													<button type="reset" id="reset" class="btn btn-default no-border-radius">Reset</button>
												</div>
											</div>
				                        </div>                                
                                </div>                                
               				</form>                 
            			</div>   <!--   ##########Portlest box -->
                        
                                               
                                              
           			</div>   <!-- ##########col-md-12 -->
          		</div>   <!-- ##########id home -->
          	</div>   <!-- ##########Row -->  
       		</div>       <!-- ##########Container -->
    	</section>    
   	</div>     <!-- ##########Closed Whole content Div -->
            
  
<div id="confirm" class="modal hide fade">
  <div class="modal-body">
    Are you sure?
  </div>
  <div class="modal-footer">
    <button type="button" data-dismiss="modal" class="btn btn-primary" id="delete">Delete</button>
    <button type="button" data-dismiss="modal" class="btn">Cancel</button>
  </div>
</div>




<?php include_once("footer.php"); ?>  
            <script>
//                function cr_Date(obj)
//                {
//                    
//                   var st = obj.getAttribute('data-posid'); 
////                   alert(st);
//                   function(st) ;
//                   onclick="cr_Date(this);" data-posid="e_date'+ sNo +'" 
//                }
//            $(function(st) {
//                    $(st).datepick({dateFormat: 'dd/mm/yyyy'}); 
//                    $(st).datepick();  
//                }); 
$(function() {
    $('#e_date1').datepick({dateFormat: 'dd/mm/yyyy'}); 
    $('#e_date1').datepick();  
});
</script>
<script type="text/javascript" >

	//--- form submission confirmation
	$('form#claim').submit(function(e) {
    	var res = confirm("Do you really aplly claim ? ");
    	if(res == false){
        	e.preventDefault();
        }
    });

	//---- Selectize Script 
	var $select = $('.selectizeGem').selectize({
    	placeholder: "Select particular",
		create     : true,
		sortField: {
						field: 'text',
						direction: 'asc'
					}
	});
	var selectize = $select[0].selectize;
	selectize.setValue("Accommodation",false);

	function createSelectize(eid){
    	$('#'+eid).selectize({
    		placeholder: "Select particular",
			create     : true,
			sortField: {
						field: 'text',
						direction: 'asc'
					}
		});
    }
    $('#reset').on("click",function(){
    	$('.selectizeGem').selectize.clear(); // Clear existing entries;
    });
	
	function setSelectizeVal(eid){
    	var selectize = $('#source'+eid).get(0).selectize;
		var current = selectize.getValue(); 
		//var option = selectize.options[ current ];
		//var mydata = option['hiddenname'];
    	$('#sourcet'+eid).val(current);
    }

    //--- Dynamic Row Creation
	$(document).ready(function () {   
	   var counter = 0;
	   $("#addrow").on("click", function () {
	    var counter = $('#addedRows tr').length - 2;
		sNo = counter+1 ;
		var newRow = $("<tr>");
	    var cols = "";
		var rtax= "'tax'";	var rquan= "'quantity'";	var rrate= "'rate'";	var rdis= "'discount'";
		var tttt= "tax";
		cols +='<td ><b>' + sNo +'</b></td>';
		//cols +='<td > <input type="text" class="form-control no-border-radius reimClaim" name="source'+ sNo +'" id="source'+ sNo +'" ></td>';
       cols +="<td ><select class='form-control no-border-radius reimClaim demo-default' name='source"+ sNo +"' id='source"+ sNo +"' placeholader='Select/Add particular' onchange='setSelectizeVal("+sNo+")'>					<option value='' selected>Select/Add particular</option>";
        cols +="<?= $particulars; ?>";
        cols +="</select><input type='text' id='sourcet"+ sNo +"' name='sourcet"+ sNo +"' value='' style='height: 1px;width: 1px;position: absolute; margin-left: 3px;margin-top: -8px;' required /> </td>";
		cols +='<td><textarea class="form-control no-border-radius reimClaim" id="claim_description'+ sNo +'" name="claim_description'+ sNo +'" required placeholder="Write Description" style="height:35px;" ></textarea></td>';
		cols +='<td ><input type="text" name="e_date'+ sNo +'" id="e_date'+ sNo +'" class="form-control reimClaim datepicker datetimepicker" value="<?= date('d/m/Y'); ?>" placeholder="Select Date"></td>';
		cols +='<td ><input class="form-control no-border-radius reimClaim" type="number" step=".001"  id="claim_total'+ sNo +'"  value="0" min="1" name="claim_total'+ sNo +'" onkeyup="overAllGrand(),test_skill()" /></td></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
		
	    newRow.append(cols);										//--- adding new product row
	    if (counter == 12) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
	    $("table.allclaims").append(newRow);
       	createSelectize("source"+sNo);
		counter++;
		
		if(sNo == 6){	 $("tr.blankRow").slideUp(3000).fadeOut("slow");	}  //----- hiding blank rows
		
	    });
	});
		$("table.allclaims").on("change", 'input[name^="inv_rate"]', function (event) {
	    calculateRow($(this).closest("tr"));
	    calculateGrandTotal();
		
		});

		$("#addedRows").on("click", "#ibtnDel", function (event) {
	    $(this).closest("tr").remove();
	    overAllGrand();test_skill();
	    calculateGrandTotal();
		
		});

$("#btnTestForm").click(function(e) {
    if($("#myForm").valid())
        alert("form is valid"); 
    else
        alert('form is NOT valid');
});
		
		function overAllGrand ()					//- function to calculate Grand total 
   		{
	  		var rowfinalCounter = 0;
      		var rowfinalCounter = $('#addedRows tr').length-2; //--Calculatin exact rows after being added
      		var start = 1;
      		var allTotal = 0;
      		for(start ; start <= rowfinalCounter; start++)
			{	
			 	allTotal += parseFloat($("#claim_total" + start).val());//parseFloat($("#inv_total" + start).val());
			}
			
        	if(allTotal > 0){
            	$("#grandTotalCal").val(allTotal.toFixed(2));
            }
        	return false;
   		}

		//-------------- CHANGE AMOUNT MONEY NUMBER INTO WORDS FUNCTION  -----------------------------------------
		var sampleValue =0;
		function test_skill() {
		    var junkVal=document.getElementById('grandTotalCal').value;
		    junkVal=Math.floor(junkVal);
		    var obStr=new String(junkVal);
		    numReversed=obStr.split("");
		    actnumber=numReversed.reverse();

		    if(junkVal != null && junkVal != undefined && Number(junkVal) >= 0)
		    {
		        if(Number(junkVal)==0){
			        document.getElementById('dddd').innerHTML=obStr+''+'Rupees Zero Only';
			        return false;
			    }
			    if(actnumber.length>9){
			        alert('Oops!!!! the Number is too big to covertes');
			        return false;
			    }
			    //--- Perfet Proceeding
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
			    document.getElementById('dddd').value=finalWord;    
		    }
		}


		function getParticipant(empName) {
			if(empName){
				$.ajax({
			        type: "POST",
			        url: "aplly_claim_ajax.php",
					dataType:"json",
			        data: {info : empName}, 
			        cache: false,

			        success: function(res){
			            $("input#userid,input#uid").val(res.name);
						$("input#ecode, input#ee").val(res.eid);
			        }
			    });
			}else{
				$("input#userid, input#userid").val("");
				$("input#ecode, input#ee").val("");
			}   
		}
 </script>
     <?php 
	if(isset($msg)){
		if(!empty($msg)){
			?>
				<script type="text/javascript">
				$(document).ready (function(){

				                $("#claim-alert").fadeTo(2000, 500).slideUp(500, function(){
				               		$("#claim-alert").slideUp(500);
				                });   
				 });
				</script>
			<?php
		}
	}
?>
</body>
</html>
<?php
}
?>



