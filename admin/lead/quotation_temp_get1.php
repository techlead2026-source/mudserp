<!DOCTYPE html>

<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Generate Quotation Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
 $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
	  	 
		 $qrynote="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rsnote = mysql_query($qrynote) or die (mysql_error($db));
      $rownote = mysql_fetch_assoc($rsnote);
	  $prefix= '';
                if($rownote['quo_prefix']){
		  $prefix = $rownote['quo_prefix']."/"; 
                }	  
	  $qrylead="select * from lead_info where sno='".$_GET['id']."'";
      $rslead = mysql_query($qrylead) or die (mysql_error($db));
      $rowlead = mysql_fetch_assoc($rslead);
	  
	  $qrypro="select * from products where category='".$rowlead['product_s']."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rowpro = mysql_fetch_assoc($rspro))
      {
         
		  $pro.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
      }
	  $qrypro="select * from services where category='".$rowlead['product_s']."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      while($rowpro = mysql_fetch_assoc($rspro))
      {
         
		  $pro.='<option value="'.$rowpro['service'].'">'.$rowpro['service'].'</option>';
      }

      // $qrytrans4="select * from lead_quotepro where company='".$_SESSION['company']."'";
      // $result4=  mysql_query($qrytrans4);	
      // echo "<pre>";
      // print_r(mysql_fetch_array($result4));
      // echo "</pre>";exit;
     // echo $_GET['temp_id'];exit;
     
	 if(isset($_POST['submit']))
	 {
	
	$queryck="select * from lead_quotepro where company= '".mysql_real_escape_string($_SESSION['company'])."' and q_no='".$_POST['q_no']."'";
  $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
  $num=  mysql_num_rows($rstrans); 
 
	if ($num==0){	

     
if(!empty($_POST['chk'])){

$qry_quote="insert into lead_quotepro (lead_id,q_no,q_adder,q_type,category,e_sub,e_cc,e_text,q_note,chk_cat,chk_com,chk_ser,chk_quo,company,template_id) values ('".mysql_real_escape_string($_POST['id'])."', '".mysql_real_escape_string($_POST['q_no'])."','".$rowuser['name']."','template', '".mysql_real_escape_string($_POST['product_s'])."', '".mysql_real_escape_string($_POST['e_sub'])."',	'".mysql_real_escape_string($_POST['e_cc'])."', '".mysql_real_escape_string($_POST['e_text'])."', '".mysql_real_escape_string($_POST['q_note'])."','".mysql_real_escape_string($_POST['chk_cat'])."','".mysql_real_escape_string($_POST['chk_com'])."','".mysql_real_escape_string($_POST['chk_ser'])."','".mysql_real_escape_string($_POST['chk_quo'])."','".$_SESSION['company']."', '".$_POST['temp_id_h']."')";
$row_quote = mysql_query($qry_quote, $db) or die (mysql_error($db));

$qrytrans3="select max(sno) as q_id from lead_quotepro where company='".$_SESSION['company']."'";
$result3=  mysql_query($qrytrans3);	
while($row3 = mysql_fetch_array($result3))
{
$q_id = $row3['q_id'];
}
$tamount = 0;
$i=0;
foreach($_POST['chk'] as $selected){
$samt = $_POST['price'][$i] * $_POST['tax'][$i] /100;
$amount = $_POST['price'][$i] + $samt;
$tamount += $amount;
$qry_trans="insert into lead_quotepro_trans (q_id,product,description,price,tax_prst,samt,amount,company) values ('".mysql_real_escape_string($q_id)."', '".mysql_real_escape_string($_POST['service'][$i])."','".mysql_real_escape_string($_POST['description'][$i])."','".mysql_real_escape_string($_POST['price'][$i])."','".mysql_real_escape_string($_POST['tax'][$i])."', '".mysql_real_escape_string($samt)."','".mysql_real_escape_string($amount)."','".$_SESSION['company']."')";
$row_trans = mysql_query($qry_trans, $db) or die (mysql_error($db));
$i++;
}

$i=0;
foreach($_POST['check'] as $selected1){
$qry_cus="insert into lead_quotecus (q_no,heading,content,company) values ('".mysql_real_escape_string($q_id)."', '".mysql_real_escape_string($_POST['c_head'][$i])."', '".mysql_real_escape_string($_POST['editor1'][$i])."','".$_SESSION['company']."')";
$row_cus = mysql_query($qry_cus, $db) or die (mysql_error($db));
$i++;
}
	

$query="update lead_quotepro set total='".$tamount."' where sno='".$q_id."' and company='".$_SESSION['company']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));
print'<script>alert ("Quotation successfully Generated");</script>';  
	print'<script>window.location="quotation_list.php?p=1"</script>';

}
else{
print'<script>alert ("Please Click the Check Box of at-least one product for which you want to generate quotation.");
history.back();</script>';  
}
}
else{
print'<script>
        alert ("Quotation No ('.$_POST['q_no'].') already generated.");
history.back();
</script>
';   
}	
	
}                 //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li><a href="lead.php?p=1"></i>View All Leads</a></li>
            <li class="active">Create Quotation</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="lead.php?p=1"></i>View All Leads</a></li>
            <li class="active">Create Quotation</li><?php
}
                
                ?>  
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Create Quotation</h1>
        </section>
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow no-border-radius pull-left">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-gift"></i>
                Enter quotation details
              </div>
            </div>
              <?php
                              $invoice="select q_no from lead_quotepro WHERE company='".$_SESSION['company']."'  order by sno DESC limit 1";
                              $invoice1=  mysql_query($invoice);  
                              while($invoice2 = mysql_fetch_array($invoice1)) {
                                $inv = $invoice2['q_no'];
                              }
                              $total_inv_cnt=1;
                            $qry_inv_cnt="select * from lead_quotepro where company='".$_SESSION['company']."'";
                            $rs_inv_cnt = mysql_query($qry_inv_cnt, $db) or die (mysql_error($db));
                            $total_inv_cnt += mysql_num_rows($rs_inv_cnt);
                            ?>
            <div class="portlet-body form">
              <form class="horizontal-form" method="post" action="quotation_temp_get1.php?p=1">
              <input type="hidden" name="temp_id_h" value="<?php echo $_GET['temp_id']; ?>">
                <div class="form-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label"><?php echo '<b>Last Quotation Number: '.$inv.'</b>'; ?></label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-list-ol"></i>
                          </span>
                          <input type="text" name="q_no" id="q_no"  value ="<?php echo $prefix."".str_pad($total_inv_cnt, 5, '0', STR_PAD_LEFT); ?>" class="form-control" placeholder="Quotation Number" required>
			  <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Product/Service Category</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-tag"></i>
                          </span>
                          <input type="text" name="product_s" id="product_s" class="form-control" readonly="true" value="<?php echo $rowlead['product_s']; ?>" required>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Company Name</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-building"></i>
                          </span>
                          <input type="text" name="lead_company" id="lead_company" class="form-control" readonly="true" placeholder="Company Name" value="<?php echo $rowlead['lead_company']; ?>" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Contact Person</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-user"></i>
                          </span>
                          <input type="text" name="person_name" id="person_name" class="form-control" readonly="true" placeholder="Contact Person" value="<?php echo $rowlead['person_name']; ?>" required>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Email Id(To)</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-envelope"></i>
                          </span>
                          <input type="text" name="e_to" id="e_to" class="form-control" placeholder="Email Id(To)" readonly="true" value="<?php echo $rowlead['email']; ?>" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Email Id(CC)</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-envelope-o"></i>
                          </span>
                          <input type="text" name="e_cc" id="e_cc" class="form-control" placeholder="Email Id(CC)">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Email Subject</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-envelope"></i>
                          </span>
                          <input type="text" name="e_sub" id="e_sub" class="form-control" placeholder="Email Subject" >
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <h3 class="form-section">Uncheck the corresponding checkbox of item's that you don't want in quotation</h3>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                          
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_com' value="yes" checked>
                          <label> Commercials</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_cat' value="yes" checked>
                          <label>Category Description</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_ser' value="yes" checked>
                          <label>Product/Service Description</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_quo' value="yes" checked>
                          <label>Quotation Notes</label>
                        </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12 mart15 mar-bot7">
                      <input type="button" class="btn blue no-border-radius" value="Add Row" onclick="addRow('dataTable')">
                      <input type="button" class="btn blue no-border-radius" value="Delete Row" onclick="deleteRow('dataTable')">
                    </div>
                    
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="table-scrollable">
                      <table class="table table-hover">
                        <thead>
                          <tr class="text-left">
                            <th>Select</th>
                            <th>Particulars</th>
                            <th style="width:30%">Description</th>
                            <th style="width:20%">Price(<?php echo $currency; ?>)</th>
                            <th style="width:20%">GST %</th>
                          </tr>
                        </thead>
                      </table>
                        <table id="dataTable" class="table table-hover">
                        <tbody>
                          <tr>
                            <td class="col-md-1"><input type="checkbox" name="chk[]" required></td>
                            <td class="col-md-2">
                              <select name='service[]' id='service' class="form-control imput-sm" required>
                                  <option value=''>Select Product/Service</option>
                                      <?php echo $pro; ?>
                              </select>
                            </td>
                            <td class="col-md-3">
                              <textarea name='description[]' id="description" class="form-control imput-sm" style='height:30px;'required></textarea>
                            </td>
                            <td class="col-md-2">
                              <input type='text' name='price[]' id="price" class="form-control imput-sm" required>
                            </td>
                            <td class="col-md-2">
                              <input type='text' name='tax[]' id="tax" class="form-control imput-sm" required>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      </div>
                    </div>
                  </div>
                   
                 <div class="row">
                    <div class="col-md-12 mart15 mar-bot7">
                      <input type="button" class="btn blue no-border-radius" value="Add Row" onclick="addRowNew()">
                      <!--<input type="button" class="btn blue no-border-radius" value="Delete Row" onclick="deleteRow('custom')">-->
                    </div>
                    
                  </div>
                    
                  <div class="row">
                    <div class="col-md-12">
                      <div class="table-scrollable">
                      <table id="custom" class="table table-hover">
                        <tbody>
                          <tr>
                              <td> <input type="checkbox" name="check[]" required> 
                                <button type="button" style="opacity: 0"><i class="fa fa-remove"></i></button>
                            </td>
                            <td>
                              <input type='text' name='c_head[]' id="c_head" class="form-control imput-sm" placeholder="Heading" required>
                              <br>
                              <textarea cols="80" name='editor1[]' rows="5" placeholder="Content" class="form-control input-sm contentCk" required></textarea>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <div class="appendFrm"></div>
                      </div>
                    </div>
                  </div>
                    
                  <div class="row">
                    <div class="col-md-6">
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption">
                            <i class="fa fa-gift"></i>
                            Quotation Notes
                          </div>
                        </div>
                        <div class="portlet-body form">
                          <textarea name="q_note" id="q_note" class="form-control no-border" rows="6" style="color:grey;" placeholder="Quotation Notes" required>
                              <?php echo $rownote['quo_note']; ?> 
                          </textarea>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption">
                            <i class="fa fa-envelope-o"></i>
                            Email Text
                          </div>
                        </div>
                        <div class="portlet-body form">
                          <textarea name="e_text" id="e_text" class="form-control no-border" placeholder="Email Text" rows="6" style="color:grey;" required>
Dear Sir/Madam,
	Refer our conversation and references, Please find the attached quote for your kind consideration.
	Waiting for quick reply.
Thanks
Regards
			  </textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-actions left" style="text-align:right;">
                  <button class="btn blue no-border-radius" type="submit" name="submit">Generate Quotation</button>
                  <button class="btn default no-border-radius" type="button">Reset</button>
				</div>
              </form>
            </div>
          </div>
        </div>
      </div>
<!----------------------- End : Your page Content ----------------------->

    <script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
<script language="javascript">
	function addRow(tableID){
	var table=document.getElementById(tableID);
	var rowCount=table.rows.length;
	var row=table.insertRow(rowCount);
	var colCount=table.rows[0].cells.length;
	for(var i=0;i<colCount;i++)
	{
	var newcell=row.insertCell(i);
	newcell.innerHTML=table.rows[0].cells[i].innerHTML;
		switch(newcell.childNodes[0].type)
		{
		case"text":newcell.childNodes[0].value="";
		break;
		case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;
		break;
		}
	}
	}
	function deleteRow(tableID)
	{
	try
	{
	var table=document.getElementById(tableID);
	var rowCount=table.rows.length;
	for(var i=0;i<rowCount;i++)
	{
		var row=table.rows[i];
		var chkbox=row.cells[0].childNodes[0];
		if(null!=chkbox&&true==chkbox.checked)
		{
			if(rowCount<=1)
			{
				alert("Cannot delete all the rows.");
				break;
			}
			table.deleteRow(i);
			rowCount--;
			i--;
		}
	}
	}
	catch(e)
	{
		alert(e);
	}
	}
	
	
	
	function addRow1(tableID){
    

	var table=document.getElementById(tableID);
	var rowCount=table.rows.length;
	var row=table.insertRow(rowCount);
	var colCount=table.rows[0].cells.length;
	for(var i=0;i<colCount;i++)
	{
	var newcell=row.insertCell(i);
	newcell.innerHTML=table.rows[0].cells[i].innerHTML;
		switch(newcell.childNodes[0].type)
		{
		case"text":newcell.childNodes[0].value="";
		break;
		case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;
		break;
		}
	}
	}
	function deleteRow1(tableID){
	try
	{
	var table=document.getElementById(tableID);
	var rowCount=table.rows.length;
	for(var i=0;i<rowCount;i++)
	{
		var row=table.rows[i];
		var chkbox=row.cells[0].childNodes[0];
		if(null!=chkbox&&true==chkbox.checked)
		{
			if(rowCount<=1)
			{
				alert("Cannot delete all the rows.");
				break;
			}
			table.deleteRow(i);
			rowCount--;
			i--;
		}
	}
	}
	catch(e)
	{
		alert(e);
	}
	}

</script>
    <?php include_once("footer.php"); ?>

<?php
} //end of check login if condition
?>




<script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>




  CKEDITOR.replaceAll('contentCk', {
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });
</script>

<script type="text/javascript">
  function addRowNew(){
  var countApp = $('.appTable').length;
  
  $('.appendFrm').append(`
      <table id="appTab`+countApp+`" class="table table-hover appTable">
        <tbody>
          <tr>
            <td>
            <input type="checkbox" checked name="check[]" required> 
            <button onclick="removeAppp(`+countApp+`)"><i class="fa fa-remove"></i></button>
            </td>
            <td>
              <input type='text' name='c_head[]' class="form-control imput-sm" placeholder="Heading" required>
              <br>
              <textarea cols="80" name='editor1[]' rows="5" placeholder="Content" class="ckeditor" id="contentCk1`+countApp+`" required></textarea>
            </td>
          </tr>
        </tbody>
      </table>
    `);
  return CKEDITOR.replace('contentCk1'+countApp);
}
CKEDITOR.replace(ckeditor);

function removeAppp(id){
  $("#appTab"+id).remove();
}
</script>








