<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Update Quotation Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
  $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
		 
	  $qrynote="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rsnote = mysql_query($qrynote) or die (mysql_error($db));
      $rownote = mysql_fetch_assoc($rsnote);
	  
		$qrylead="select * from lead_info where sno='".$_GET['id']."'";
      $rslead = mysql_query($qrylead) or die (mysql_error($db));
      $rowlead = mysql_fetch_assoc($rslead);
	  	  
	  
	  
	 if(isset($_POST['submit']))
	 {
	
	
if(!empty($_POST['chk'])){

$qry_quote="update lead_quotepro set e_sub='".mysql_real_escape_string($_POST['e_sub'])."',e_cc='".mysql_real_escape_string($_POST['e_cc'])."',e_text='".mysql_real_escape_string($_POST['e_text'])."',q_note='".mysql_real_escape_string($_POST['q_note'])."',chk_cat='".mysql_real_escape_string($_POST['chk_cat'])."',chk_com='".mysql_real_escape_string($_POST['chk_com'])."',chk_ser='".mysql_real_escape_string($_POST['chk_ser'])."',chk_quo='".mysql_real_escape_string($_POST['chk_quo'])."' where sno='".$_POST['sno']."' and company='".$_SESSION['company']."'";
$row_quote = mysql_query($qry_quote, $db) or die (mysql_error($db));

$querydlt="delete from lead_quotepro_trans where q_id='".$_POST['sno']."' and company='".$_SESSION['company']."'";
$rsdlt = mysql_query($querydlt, $db) or die (mysql_error($db));


$tamount = 0;
$i=0;
foreach($_POST['chk'] as $selected){
$samt = $_POST['price'][$i] * $_POST['tax'][$i] /100;
$amount = $_POST['price'][$i] + $samt;
$tamount += $amount;
$qry_trans="insert into lead_quotepro_trans (q_id,product,description,price,tax_prst,samt,amount,company) values ('".mysql_real_escape_string($_POST['sno'])."', '".mysql_real_escape_string($_POST['service'][$i])."','".mysql_real_escape_string($_POST['description'][$i])."',	'".mysql_real_escape_string($_POST['price'][$i])."','".mysql_real_escape_string($_POST['tax'][$i])."', '".mysql_real_escape_string($samt)."', '".mysql_real_escape_string($amount)."','".$_SESSION['company']."')";
$row_trans = mysql_query($qry_trans, $db) or die (mysql_error($db));
$i++;
}


$querydlt1="delete from lead_quotecus where q_no='".$_POST['sno']."' and company='".$_SESSION['company']."'";
$rsdlt1 = mysql_query($querydlt1, $db) or die (mysql_error($db));

$i=0;
foreach($_POST['check'] as $selected1){
$qry_cus="insert into lead_quotecus (q_no,heading,content,company) values ('".mysql_real_escape_string($_POST['sno'])."', '".mysql_real_escape_string($_POST['c_head'][$i])."', '".mysql_real_escape_string($_POST['editor1'][$i])."','".$_SESSION['company']."')";
$row_cus = mysql_query($qry_cus, $db) or die (mysql_error($db));
$i++;
}


$query="update lead_quotepro set total='".$tamount."' where sno='".$_POST['sno']."' and company='".$_SESSION['company']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));
print'<script>alert ("Quotation successfully Edited");</script>';  
	print'<script>window.location="quotation_list.php?p=1"</script>';
}
else{
print'<script>alert ("Please Click the Check Box of at-least one service for which you want to generate quotation.");
history.back();</script>';  
}


	
} 

	  $qryquote="select * from lead_quotepro where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rsquote = mysql_query($qryquote) or die (mysql_error($db));
      $rowquote = mysql_fetch_assoc($rsquote);
	  
	  $qrylead="select * from lead_info where sno='".$rowquote['lead_id']."'";
      $rslead = mysql_query($qrylead) or die (mysql_error($db));
      $rowlead = mysql_fetch_assoc($rslead);
		
	  $qrypro="select * from services where category='".$rowlead['product_s']."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $ser='';
	  while($rowpro = mysql_fetch_assoc($rspro))
      {
         
		  $ser.='<option value="'.$rowpro['service'].'">'.$rowpro['service'].'</option>';
      }
	  $qrypro="select * from products where category='".$rowlead['product_s']."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      while($rowpro = mysql_fetch_assoc($rspro))
      {
         
		  $ser.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li><a href="quotation_list.php?p=1"></i>View Quotation</a></li>
            <li class="active">Update Quotation</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Quotation</h1>
        </section>
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow no-border-radius pull-left">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-gift"></i>
                Update quotation details
              </div>
            </div>
            <div class="portlet-body form">
              <form class="horizontal-form" method="post" action="quotation_temp_edit.php?p=1">
                <div class="form-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="control-label">Quotation Number</label>
                        <div class="input-group">
                          <span class="input-group-addon">
                            <i class="fa fa-list-ol"></i>
                          </span>
                          <input type="text" name="q_no" id="q_no" readonly="true" class="form-control" value="<?php echo $rowquote['q_no']; ?>" placeholder="Quotation" required>
                            <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>" required>
                            <input type="hidden" name="sno" id="sno" value="<?php echo $rowquote['sno']; ?>" required>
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
                          <input type="text" name="product_s" id="product_s" class="form-control" readonly="true" value="<?php echo $rowquote['category']; ?>" required>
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
                          <input type="text" name="e_cc" id="e_cc" class="form-control" placeholder="Email Id(CC)" value="<?php echo $rowquote['e_cc']; ?>">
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
                          <input type="text" name="e_sub" id="e_sub" class="form-control" placeholder="Email Subject" value="<?php echo $rowquote['e_sub']; ?>" required>
                        </div>
                      </div>
                    </div>
                  </div>
                    <?php
                        if($rowquote['chk_cat']=='yes')
                        {	
                        $chk_cat = 'checked';
                        }else{ $chk_cat = ''; }

                        if($rowquote['chk_com']=='yes')
                        {	
                        $chk_com = 'checked';
                        }else{ $chk_com = ''; }

                        if($rowquote['chk_ser']=='yes')
                        {	
                        $chk_ser = 'checked';
                        }else{ $chk_ser = ''; }

                        if($rowquote['chk_quo']=='yes')
                        {	
                        $chk_quo = 'checked';
                        }else{ $chk_quo = ''; }

                    ?>
                  <div class="row">
                    <div class="col-md-12">
                      <h3 class="form-section">Uncheck the corresponding checkbox of item's that you don't want in quotation</h3>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_cat' value="yes" <?php echo $chk_cat; ?>>
                          <label>Category Description</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_com' value="yes" <?php echo $chk_com; ?>>
                          <label> Commercials</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_ser' value="yes" <?php echo $chk_ser; ?>>
                          <label>Product/Service Description</label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                          <input type='checkbox' name='chk_quo' value="yes" <?php echo $chk_quo; ?>>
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
                                      <?php echo $ser; ?>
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
                      <input type="button" class="btn blue no-border-radius" value="Add Row" onclick="addRow('custom')">
                      <input type="button" class="btn blue no-border-radius" value="Delete Row" onclick="deleteRow('custom')">
                    </div>
                    
                  </div>
                    
                  <div class="row">
                    <div class="col-md-12">
                      <div class="table-scrollable">
                      <table id="custom" class="table table-hover">
                        <tbody>
                          <tr>
                            <td><input type="checkbox" name="check[]" required></td>
                            <td>
                              <input type='text' name='c_head[]' id="c_head" class="form-control imput-sm" placeholder="Heading" required>
                              <textarea cols="80" name='editor1[]' rows="5" placeholder="Content" class="form-control input-sm" required></textarea>
                            </td>
                          </tr>
                        </tbody>
                      </table>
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
                          <textarea name="q_note" id="q_note" class="form-control no-border" rows="6" placeholder="Quotation Notes" required><?php echo $rowquote['q_note']; ?></textarea>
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
                          <textarea name="e_text" id="e_text" class="form-control no-border" rows="6" placeholder="Email Text" required><?php echo $rowquote['e_text']; ?></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-actions left" style="text-align:right;">
                  <button class="btn blue no-border-radius" type="submit" name="submit">Update Quotation</button>
				  <button class="btn default no-border-radius" type="button">Reset</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
<!----------------------- End : Your page Content ----------------------->
<script language="javascript">
	function addRow(tableID)
	{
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
	
	
	
	function addRow1(tableID)
	{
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
	function deleteRow1(tableID)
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

</script>
    <?php include_once("footer.php"); ?>

<?php
} //end of check login if condition
?>