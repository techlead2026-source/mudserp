<!DOCTYPE html>
<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val==1)
{
     
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Edit Custom Status Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//     
     
  
	  
	if (isset($_POST['submit']))
    { 
        $field_name =$_REQUEST['field-name'];
        $input_type =$_REQUEST['input-type'];
        $custom =$_REQUEST['custom'];

        

        

        $qrycat="select status_data from custom_lead_status where company_id='".$_SESSION['company_id']."'";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        while($row_cat = mysql_fetch_assoc($rscat)){
          $old_status_data = $row_cat['status_data'];
        }
        $old_status_data = str_replace('[', '', $old_status_data);
        $old_status_data = str_replace(']', '', $old_status_data);
        $old_status_data = str_replace('"', '', $old_status_data);
        $old_status_data = explode(",",$old_status_data);

        $arr_dffs = array_diff($custom, $old_status_data);
        $array_merge = array_merge($arr_dffs, $old_status_data);

        if( php8_count($arr_dffs) > 0){
          ##$custom = array_unique($array_merge);
          $custom = $custom;
        } else {
          $custom = $custom;
        }
          
        
        

        

        if($custom){
             $custom_data =json_encode($custom);
        }else{
            $custom_data='';
        }
        $qualified_data =$_REQUEST['qualify_data'];
        $qualified_followup =$_REQUEST['qualify_followup'];
        if($qualified_data){
            $qualified_data =json_encode($qualified_data);
        }else{
            $qualified_data='';
        }
        if($qualified_followup){
          $qualified_followup =json_encode($qualified_followup);
      }else{
          $qualified_followup='';
      }
        //                echo "KKR";
        //                echo $custom_data;
        $comp_id =$_SESSION['company_id']; 
        $qrycat="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rscat); 
        if($rowre){
          $query="update custom_lead_status set field_name='".$field_name."'"
                . ",status_data='".$custom_data."'" . ",qualified_data='".$qualified_data."'" 
                . ", qualified_followup = '".$qualified_followup."' where company_id='".$comp_id."'";   
        }else{
           $query ="INSERT INTO custom_lead_status (field_name,status_data, qualified_data,qualified_followup,company_id) VALUES ('$field_name','$custom_data','$qualified_data', '$qualified_followup', $comp_id)"; 
        }
        //		echo $query;		
        $rstran = mysql_query($query, $db) or die (mysql_error($db));

        print'<script>alert ("Edit Custom Status Successfully");</script>';  
        print'<script>window.location="add_lead_status.php?p=1";</script>';
    }
     
	?>
<html lang="en">
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a > Edit Custom Status</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1> Edit Custom Status</h1>
        </section>
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Edit Custom Status
                </div>
              </div>
  
            <div class="portlet-body form">
                <div class="col-md-5">
                    <?php  
                        $qrycat="select * from custom_lead_status where company_id='".$_SESSION['company_id']."' order by sno DESC";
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
                        $custom_checked =  json_decode($row_cat['qualified_data']);
                        $custom_checked_f = json_decode($row_cat['qualified_followup']);
                        $cust_col_name =$row_cat['field_name'];
                        ?> 
                            <div class="col-md-12">
                                 <div class="form-group">
                                    <label class="control-label"><?php echo $row_cat['field_name']; ?></label>
                                    <select class="form-control no-border-radius" name="col_<?php echo $ipi;?>"  >
                                        <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                        <?php  foreach($df as $re)
                                            {
                                            echo "<option value='$re'>$re</option>";
                                //                                                        echo $re;
                                            }
                                            ?>
                                      </select>
                                  </div>
                              </div>     
                            <?php
                            //                                    } 
                        }
                        ?> 
                </div>
                
                <form role="form" method="post" class="form-horizontal" action="add_lead_status.php" enctype="multipart/form-data">
                     <div class="col-md-7">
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
                    <div class="form-group col-md-10">
                        <table id="custom-field-value" class="table table-striped table-bordered table-hover" style="display: <?php echo $dat;?>">
                        <thead>
                          <tr>
                            <td class="text-left required">Qualified Item</td>
                            <td class="text-left required">Followup Item</td>
                            <td class="text-left required">Item Value Name</td>
                            <!--<td class="text-right">Sort Order</td>-->
                            <td></td>
                          </tr>
                        </thead>
                        <tbody>
                            <!--
                            <tr> 
                                <td>
                                    <input type="checkbox" name="qualify_data[]" value="New Lead" checked >
                                </td>
                                <td class="text-left" style="">    
                                  <div class="input-group1"> 
                                        <input type="text" name="custom[]" value="New Lead" class="form-control" readonly>
                                  </div> 
                                </td>
                                <td class="text-left">
                                    
                                </td>
                            </tr>

                            <tr> 
                                <td>
                                    <input type="checkbox" name="qualify_data[]" value="Converted" >
                                </td>
                                <td class="text-left" style="">    
                                  <div class="input-group1"> 
                                        <input type="text" name="custom[]" value="Converted" class="form-control" readonly>
                                  </div> 
                                </td>
                                <td class="text-left">
                                    
                                </td>
                            </tr>

                            <tr> 
                                <td>
                                    <input type="checkbox" name="qualify_data[]" value="Visited" checked >
                                </td>
                                <td class="text-left" style="">    
                                  <div class="input-group1"> 
                                        <input type="text" name="custom[]" value="Visited" class="form-control" readonly>
                                  </div> 
                                </td>
                                <td class="text-left">
                                    
                                </td>
                            </tr>
                          -->
                          
                          <?php 
                            if($df) { 
                               $upo=0;
                                foreach($df as $re){
                                    $upo++;  
                                    // echo "<option value='$re'>$re</option>"; 
                                    if(in_array($re, $custom_checked)){
                                        $qualified = 'checked';
                                    }else{
                                        $qualified = '';
                                    }
                                    if(in_array($re, $custom_checked_f)){
                                      $qualified_r = 'checked';
                                  }else{
                                      $qualified_r = '';
                                  }
                                    ?>
                                    <tr id="custom<?php echo $upo;?>"> 
                                        <td>
                                            <input type="checkbox" name="qualify_data[]" value="<?php echo $re;?>" <?php echo $qualified;?>>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="qualify_followup[]" value="<?php echo $re;?>" <?php echo $qualified_r;?>>
                                        </td>
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="<?php echo $re;?>" <?php if($re == "New Lead" || $re == "Converted" || $re == "Visited"){ echo "readonly";} ?> class="form-control" maxlength="30">
                                          </div> 
                                        </td>
                                        <td class="text-left">
                                          <?php if($re == "New Lead" || $re == "Converted" || $re == "Visited"){ } else { ?>
                                            <button type="button" onclick="$('#custom<?php echo $upo;?>').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                                          <?php } ?>
                                        </td>
                                   </tr>
                                <?php
                                }
                            } else { ?>
                                  <tr id="custom1"> 
                                        <td>
                                            <input type="checkbox" name="qualify_data[]" value="New Lead" checked>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="qualify_followup[]" value="New Lead" checked>
                                        </td>
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="New Lead" readonly class="form-control">
                                          </div> 
                                        </td>
                                        <td class="text-left">
                                          
                                        </td>
                                   </tr>
                                   <tr id="custom2"> 
                                        <td>
                                            <input type="checkbox" name="qualify_data[]" value="Converted" >
                                        </td>
                                        <td>
                                            <input type="checkbox" name="qualify_followup[]" value="Converted" >
                                        </td>
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="Converted" readonly class="form-control" >
                                          </div> 
                                        </td>
                                        <td class="text-left">
                                          
                                        </td>
                                   </tr>
                                   <tr id="custom3"> 
                                        <td>
                                            <input type="checkbox" name="qualify_data[]" value="Visited" checked>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="qualify_followup[]" value="Visited" checked>
                                        </td>
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="Visited" readonly class="form-control">
                                          </div> 
                                        </td>
                                        <td class="text-left">
                                          
                                        </td>
                                   </tr>
                                   


                      <?php }
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <td colspan="1"></td>
                            <td class="text-left"></td>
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

var custom_field_value_row = 100; 

function addCustomFieldValue() {
	html  = '<tr id="custom' + custom_field_value_row + '">';	
  html += '  <td class="text-left" style=""></td>';
  html += '  <td class="text-left" style=""></td>';
    html += '  <td class="text-left" style="">';
		html += '    <div class="input-group1">';
	html += '     <input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" maxlength="20" />';
    html += '    </div>';
		html += '  </td>';
	html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
	html += '</tr>';	
	
	$('#custom-field-value tbody').append(html);
	
	custom_field_value_row++;
}
//--></script>


