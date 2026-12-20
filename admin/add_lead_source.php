<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
     
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Edit Custom Source Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//     
     
    $qrycat="select * from user where company='".$_SESSION['company']."' and lead='yes' order by name";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $emp_list='';
    while($rowcat = mysql_fetch_assoc($rscat))
    {
        $emp_list.='<option value="'.$rowcat['sno'].'">'.$rowcat['name'].' ['.$rowcat['lead_source'].']  ['.$rowcat['lead_bal'].']</option>';
    }
	
	//------------get product/service--------------------//
	$qryser="select * from services WHERE company='".$_SESSION['company']."'";
      $rsser = mysql_query($qryser,$db) or die (mysql_error($db));
      $ser='<option value="">-- Select Product/Service --</option>';
	  while($rowser = mysql_fetch_assoc($rsser))
      {
          $ser.='<option value="'.$rowser['service'].'">'.$rowser['service'].'</option>';
	  }
	  
	  $qrypro="select * from products WHERE company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro,$db) or die (mysql_error($db));
      while($rowpro = mysql_fetch_assoc($rspro))
      {
          $ser.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
	  }
	//------------get product/service--------------------//


     if ($_POST['update_lead']) {


			$source_name =$_REQUEST['source_name'];
             $emp_sno =$_POST['emp_name'];
             $lead_bal =$_POST['lead_bal'];
             $sno_assign =$_POST['sno_assign'];
             $product =$_POST['product'];
             $date = date('Y:m-d h:i:sa');

             // if ($lead_bal) {
               # code...
              $query1="update assign_lead_autoo set  Balance='".$lead_bal."', product = '".$product."' where id='".$sno_assign."'";    	
              $rstran = mysql_query($query1, $db) or die (mysql_error($db));  

               print'<script>alert ("Edit lead Source Assign Successfully");</script>';  
     print'<script>window.location="add_lead_source.php?p=1";</script>';

   # code...
 }
	  
	 if (isset($_POST['submit_1']))
         { 
             $source_name =$_REQUEST['source_name'];
             $emp_sno =$_REQUEST['emp_name'];
             $lead_bal =$_REQUEST['lead_bal'];
             $product =$_REQUEST['product'];
              // $query1="update user set lead_source='".$source_name."', lead_bal='".$lead_bal."' where sno='".$emp_sno."'";   
              // $rstran = mysql_query($query1, $db) or die (mysql_error($db));  
   $qrycat="select * from user where company='".$_SESSION['company']."' and sno='".$emp_sno."' ";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $rscat = mysql_fetch_assoc($rscat); 

              $date = date('Y:m-d h:i:sa');
              $query_dpt="insert into assign_lead_autoo (emp_name,Source,Balance,assign_by,created_date,status,product,company_id) values ('".$rscat['name']."','".mysql_real_escape_string($source_name)."','".mysql_real_escape_string($lead_bal)."','".mysql_real_escape_string($emp_sno)."','".mysql_real_escape_string($date)."','1','".mysql_real_escape_string($product)."','".mysql_real_escape_string($_SESSION['company_id'])."')";
  $rs_dpt = mysql_query($query_dpt, $db) or die (mysql_error($db)); 
               print'<script>alert ("Edit lead Source Assign Successfully");</script>';  
     print'<script>window.location="add_lead_source.php?p=1";</script>';
         }
	 if (isset($_POST['submit']))
         { 
                $field_name =$_REQUEST['field-name'];
                $input_type =$_REQUEST['input-type'];
                $custom =$_REQUEST['custom']; 
                $display_custom =$_REQUEST['display_custom']; 
				
                if($custom){
                     $custom_data =json_encode($custom);
                }else{
                    $custom_data='';
                }
				
				// Check if both arrays are present and valid
				if (!empty($custom) && is_array($custom) && is_array($display_custom)) {
					$assoc_custom = [];

					foreach ($custom as $i => $key) {
						// Sanity check to avoid undefined index
						if (isset($display_custom[$i])) {
							$assoc_custom[$key] = $display_custom[$i];
						}
					}

					$display_data = json_encode($assoc_custom);
				} else {
					$display_data = '';
				}
				
				
//                echo "KKR";
//                echo $custom_data;
                $comp_id =$_SESSION['company_id']; 
                $qrycat="select * from custom_lead_source where company_id='".$_SESSION['company_id']."'";
                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                 $rowre = mysql_fetch_assoc($rscat); 
                if($rowre){
                  $query="update custom_lead_source set field_name='".$field_name."'"
                        . ",status_data='".$custom_data."',display_status_data = '".$display_data."'"
                        . " where company_id='".$comp_id."'";     
                }else{
                   $query ="INSERT INTO custom_lead_source (field_name,status_data,company_id)
VALUES ('$field_name','$custom_data', $comp_id)"; 
                }
//		echo $query;		
                $rstran = mysql_query($query, $db) or die (mysql_error($db));    
            

    print'<script>alert ("Edit Custom Source Successfully");</script>';  
     print'<script>window.location="add_lead_source.php?p=1";</script>';
         }
     
	 ?>
<html lang="en">
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a > Edit Custom Source</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1> Edit Custom Source</h1>
        </section>
  
  
  
  
  
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Edit Custom Source
                </div>
              </div>
  
            <div class="portlet-body form">
                <div class="col-md-7">
                    <form role="form" method="post"  action="add_lead_source.php" enctype="multipart/form-data">
                        
                   <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Employee List</label>
                           <select class="form-control no-border-radius" name="emp_name"  required="">
                               <option value="">Select Employee Name</option>
                               <?php echo $emp_list;   ?>
                             </select>
                         </div>
                     </div>
                     <?php  
                                $qrycat="select * from custom_lead_source where company_id='".$_SESSION['company_id']."'";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                {  
                                $a_link="edit_extra_information.php?field_sno=".$row_cat['sno'];
                                $edit_link ="";
                                $delete_link ="";
//                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['status_data']);
                                        $dsd =  json_decode($row_cat['display_status_data']);
                                        $cust_col_name =$row_cat['field_name'];
                                          ?> 
                                    <div class="col-md-12">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name']; ?></label>
                                            <select class="form-control no-border-radius" name="source_name"  required="">
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    echo "<option value='$re'>$re</option>";
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
//                                    } 
                                }
                            
                                ?> 
                     <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Product/Service</label>
                           <select class="form-control no-border-radius" name="product"  required="">
                               <?php echo $ser;   ?>
                             </select>
                         </div>
                     </div>
                    <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Lead Balance</label>
                            <input class="form-control" type="text" name="lead_bal" value="" required>
                         </div>
                     </div> 
                        
                        <div class="form-group col-md-12">
                        <label style="width: 100%"> &nbsp;<br></label>
                        <input type="submit" name="submit_1" value="Assing Source" class="btn blue no-border-radius">
                    </div>
               </form>
                <table class="table">
                  <tr>
                    <th>Sno</th>
                    <th>Employee List</th>
                    <th>Source Address</th>
                    <th>Product</th>
                    <th>Lead Balance</th>
                    <th>Action</th>
                  </tr>

                  <?php

    $qrycat="select * from assign_lead_autoo where company_id='".$_SESSION['company_id']."'  order by Source";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $emp_list='';
    $i = 0;
    while($rowcat = mysql_fetch_assoc($rscat))
    {

      if($rowcat['Balance'] != 0){

      $i++;
	  
	  //------------get product/service--------------------//
	$qrysers="select * from services WHERE company='".$_SESSION['company']."'";
      $rssers = mysql_query($qrysers,$db) or die (mysql_error($db));
      $sers='<option value="">-- Select Product/Service --</option>';
	  while($rowsers = mysql_fetch_assoc($rssers))
      {
		  if($rowcat['product'] == $rowsers['service']){
			  $ss = 'selected';
		  }else{
			  $ss = '';
		  }
			$sers.='<option '.$ss.' value="'.$rowsers['service'].'">'.$rowsers['service'].'</option>';
	  }
	  
	  $qrypros="select * from products WHERE company='".$_SESSION['company']."'";
      $rspros = mysql_query($qrypros,$db) or die (mysql_error($db));
      while($rowpros = mysql_fetch_assoc($rspros))
      {
		  if($rowcat['product'] == $rowpros['product']){
			  $ss = 'selected';
		  }else{
			  $ss = '';
		  }
          $sers.='<option '.$ss.' value="'.$rowpros['product'].'">'.$rowpros['product'].'</option>';
	  }
	//------------get product/service--------------------//
                   ?>
                  <tr>
                    <td><?php echo $i; ?></td>

                    <form action="add_lead_source.php" method="POST">
                    <td><?php echo $rowcat['emp_name']; ?></td>
                    <td><?php echo $rowcat['Source']; ?></td>
                    <td>
						<select class="form-control no-border-radius" name="product"  required=""><?php echo $sers; ?></select>
					</td>
                    <td> 
						<input type="" name="lead_bal" value="<?php echo $rowcat['Balance']; ?>" ><input type="hidden" name="source_name" value="<?php echo $rowcat['Source']; ?>" >
					</td>
                     <input type="hidden" name="emp_name" value="<?php echo $rowcat['assign_by']; ?>" >
                     <input type="hidden" name="sno_assign" value="<?php echo $rowcat['id']; ?>" >
                    <td>
                    <input type="Submit" value="Submit" class="btn btn-primary" name="update_lead">
                  </td>
                  </form>
                  </tr>

                <?php

              }
                 } ?>
                </table>
                </div>
                
                <form role="form" method="post" class="form-horizontal" action="add_lead_source.php" enctype="multipart/form-data">
                     <div class="col-md-5"> 
                        <p>&nbsp;</p>
                       
                    <label class="col-md-4"> Box Field Name</label>
                    <div class="form-group col-md-6">
                        <input type="text" name="field-name" value="<?php echo $cust_col_name; ?>" placeholder="Box Field Name" class="form-control" />
                    </div> 
                    <label class="col-md-4"> Choose Box Type</label>
                    <div class="form-group col-md-6">
                        <select name="input-type" id="input-type" class="form-control">
                <optgroup label="Choose">
                                <option value="select">Select</option>
                                </optgroup> 
 
              </select>
                    </div>
                   <?php $dat='';
                    ?>
                   
                    <div class="form-group col-md-12">
                        <table id="custom-field-value" class="table table-striped table-bordered table-hover" style="display: <?php echo $dat;?>">
            <thead>
              <tr>
                <td class="text-left required">Item Display Name</td>
                <td class="text-left required">Item Value Name</td>
                <!--<td class="text-right">Sort Order</td>-->
                <td></td>
              </tr>
            </thead> 
            <tbody><?php 
               if($df) { 
                   $upo=0;
               foreach($df as $re)
                        {
                   $upo++;  
//                   echo "<option value='$re'>$re</option>"; 
                        ?>
               <tr id="custom<?php echo $upo;?>"> 
                  <td class="text-left" style=""> 
                      <div class="input-group1"> 
                          <input type="text" name="display_custom[]" value="<?php echo $dsd->$re?>" class="form-control">
                      </div> 
                  </td>
                  <td class="text-left" style=""> 
                      <div class="input-group1"> 
                          <input type="text" name="custom[]" value="<?php echo $re;?>" class="form-control">
                      </div> 
                  </td>
                  <td class="text-left">
                      <button type="button" onclick="$('#custom<?php echo $upo;?>').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                  </td>
              </tr>
                        <?php
                        }
               }
                        ?>
                                        </tbody>
            <tfoot>
              <tr>
                <td colspan="1"></td>
                <td colspan="1"></td>
                <td class="text-left"><button type="button" onclick="addCustomFieldValue();"  data-toggle="tooltip" title="Add Custom Field" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button></td>
              </tr>
              
            </tfoot>
          </table>
                    </div>
                   
                      
                    <div class="clearfix"></div>
                    <div class="form-group col-md-4 pull-right">
                        <label style="width: 100%"> &nbsp;<br></label>
                        <input type="hidden" name="sno" value="<?php echo $row_cat['sno']; ?>" />
                            <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                    </div>
                     </div>
                </form>
                <div class="clearfix"></div>
                
                            
                              
            </div>
	    		</div>
    		</div>
    	</div>
 
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>
<script language="JavaScript" type="text/javascript">
$(document).ready(function(){
    $("a.delete").click(function(e){
        if(!confirm('Are you sure?')){
            e.preventDefault();
            return false;
        }
        return true;
    });
});
</script>
<script type="text/javascript">
    function check_priority(){
               var check_priority =$('#input-sort-order').val();
                var dt="check_priority="+check_priority;
                $.ajax({
                   url: 'check_priority.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   crossDomain : true,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                      if(result.priority=='FALSE'){
                        $('#priority_msg').html(result.priority_msg);
                         $('#input-sort-order').val('');  
                      }else{
                        $('#priority_msg').html(result.priority_msg);
                      }
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }

            <!--
$('select[name=\'input-type\']').on('change', function() {
	if (this.value == 'select' || this.value == 'radio' || this.value == 'checkbox') {
		$('#custom-field-value').show();
		$('#display-value').hide();
	} else {
		$('#custom-field-value').hide();
		$('#display-value').show();
	}
	
	if (this.value == 'date') {
		$('#display-value > div').html('<div class="input-group1 date"><input type="text" name="value" value="' + $('#input-value').val() + '" placeholder="Value" data-date-format="YYYY-MM-DD" id="input-value" class="form-control" /><span class="input-group-btn"><button type="button" class="btn btn-default"><i class="fa fa-calendar"></i></button></span></div>');
	} else if (this.value == 'time') {
		$('#display-value > div').html('<div class="input-group1 time"><input type="text" name="value" value="' + $('#input-value').val() + '" placeholder="Value" data-date-format="HH:mm" id="input-value" class="form-control" /><span class="input-group-btn"><button type="button" class="btn btn-default"><i class="fa fa-calendar"></i></button></span></div>');
	} else if (this.value == 'datetime') {
		$('#display-value > div').html('<div class="input-group1 datetime"><input type="text" name="value" value="' + $('#input-value').val() + '" placeholder="Value" data-date-format="YYYY-MM-DD HH:mm" id="input-value" class="form-control" /><span class="input-group-btn"><button type="button" class="btn btn-default"><i class="fa fa-calendar"></i></button></span></div>');
	} else if (this.value == 'textarea') {
		$('#display-value > div').html('<textarea name="value" placeholder="Value" id="input-value" class="form-control">' + $('#input-value').val() + '</textarea>');
	} else {
		$('#display-value > div').html('<input type="text" name="value" value="' + $('#input-value').val() + '" placeholder="Value" id="input-value" class="form-control" />');
	}
	 
});

$('select[name=\'type\']').trigger('change');

var custom_field_value_row = 0; 

function addCustomFieldValue() {
	html  = '<tr id="custom' + custom_field_value_row + '">';		
    html += '  <td class="text-left" style="">';
		html += '    <div class="input-group1">';
	html += '     <input type="text" name="display_customcustom[]" value="" placeholder="Display Value Name" class="form-control" />';
    html += '    </div>';
		html += '  </td>';
    html += '  <td class="text-left" style="">';
		html += '    <div class="input-group1">';
	html += '     <input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" />';
    html += '    </div>';
		html += '  </td>';
	html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
	html += '</tr>';	
	
	$('#custom-field-value tbody').append(html);
	
	custom_field_value_row++;
}
//--></script>


