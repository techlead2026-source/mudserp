<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
     
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Additional Information Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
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
                $col_order =$_REQUEST['sort_order'];
                $custom =$_REQUEST['custom']; 
                $field_r =$_REQUEST['field_r']; 
//                print_r($custom);
                if($custom){
                     $custom_data =json_encode($custom);
                }else{
                    $custom_data='';
                }
//                echo "KKR";
//                echo $custom_data;
                $comp_id =$_SESSION['company_id']; 
                   $query ="INSERT INTO customer_extra_info (field_name,field_r,type, value, col_order,company_id)
VALUES ('$field_name','$field_r','$input_type','$custom_data', '$col_order',$comp_id)";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));    
            

    print'<script>alert ("Add Additional Information Updated Successfully");</script>';  
     print'<script>window.location="add_customer_extra.php?p=1";</script>';
         }
    $qrytransv="select * from customer_extra_info where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
      if($rowre){
//          print_r($rowre);
      }
//	$qrytransv="select * from user where level='admin' and company='".$_SESSION['company']."'";
//      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
//      $rowre = mysql_fetch_assoc($rstransv); 
	 ?>
<html lang="en">
  <head>
<!---
	<style>
	.control-label{
	text-align:left;
	float:left;
	}
	</style>
	--->
  </head>
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <!---      <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li> -->
            <li class="active"><a >Settings Add Additional Information</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Settings Add Additional Information</h1>
        </section>
  
  
  
  
  
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Settings Add Additional Information
                </div>
              </div>
  
            <div class="portlet-body form">
                <div class="col-md-5">
                     <?php  
                                $qrycat="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                { $ipi++;
                                $a_link="edit_customer_info.php?field_sno=".$row_cat['sno'];
                                $edit_link ="&nbsp;&nbsp;&nbsp;&nbsp;<a href='$a_link'><i class='fa fa-edit'></i></a>";
                                $delete_link ="&nbsp;&nbsp;&nbsp;&nbsp;<a class='delete' href='delete_extra_information.php?customer=1&field_sno=".$row_cat['sno']."'><i class='fa fa-trash-o'></i></a>";
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-12">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $ipi."."; echo $row_cat['field_name']."[Priority:".$row_cat['col_order']."]"; echo $edit_link." ".$delete_link;?></label>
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
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-12">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $ipi.". "; echo $row_cat['field_name']."[Priority:".$row_cat['col_order']."]"; echo $edit_link." ".$delete_link;?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="radio" name="col_'.$ipi.'"  value="'.$re.'">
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
                                    <div class="col-md-12">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $ipi.". "; echo $row_cat['field_name']."[Priority:".$row_cat['col_order']."]"; echo $edit_link." ".$delete_link;?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="checkbox" name="col_'.$ipi.'"  value="'.$re.'">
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
                                <div class="col-md-12">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $ipi.". "; echo $row_cat['field_name']."[Priority:".$row_cat['col_order']."]"; echo $edit_link." ".$delete_link;?></label>
                                        <textarea class="form-control no-border-radius"  name="col_<?php echo $ipi;?>" ><?php echo $row_cat['value'];?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-12">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $ipi.". "; echo $row_cat['field_name']."[Priority:".$row_cat['col_order']."]"; echo $edit_link." ".$delete_link;?></label>
                                        <input class="form-control no-border-radius" type="<?php echo $row_cat['type'];?>" name="col_<?php echo $ipi;?>"  autocomplete="off" value="<?php echo $row_cat['value'];?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%3==0){
                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                ?> 
                </div>
                <?php if($ipi<=15) { ?>
                <form role="form" method="post" class="form-horizontal" action="add_customer_extra.php" enctype="multipart/form-data">
                     <div class="col-md-7">
                        <p>&nbsp;</p>
                        <label class="col-md-4"> Set Box Position [1-15]</label>
                        <div class="form-group col-md-6">
                            <input type="text" name="sort_order"   onkeyup="check_priority();" required=""  value="" placeholder="Set Box Position" id="input-sort-order" class="form-control" />
                            <span id="priority_msg"></span>
                        </div>
                         <label class="col-md-4"> Box Field Name</label>
                    <div class="form-group col-md-6">
                        <input type="text" name="field-name" value="" placeholder="Box Field Name" class="form-control" />
                    </div> 
                         <label class="col-md-4"> Field Required</label>
                    <div class="form-group col-md-6">
                        <select name="field_r" id="field_r" class="form-control">
                             <option value="">No</option>
                             <option value="required">Yes</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Choose Box Type</label>
                    <div class="form-group col-md-6">
                        <select name="input-type" id="input-type" class="form-control">
                <optgroup label="Choose">
                                <option value="select">Select</option>
                                                <option value="radio">Radio</option>
                                                <!--<option value="checkbox">Checkbox</option>-->
                                </optgroup>
                <optgroup label="Input">
                                <option value="text">Text</option>
                                                <option value="textarea">Textarea</option>
                                </optgroup>
<!--                <optgroup label="File">
                                <option value="file">File</option>
                                </optgroup>-->
<!--                <optgroup label="Date">
                                <option value="date">Date</option>
                                                <option value="time">Time</option>
                                                <option value="datetime">Date &amp; Time</option>
                                </optgroup>-->
              </select>
                    </div>
                   
                   
                    <div class="form-group col-md-10">
        <table id="custom-field-value" class="table table-striped table-bordered table-hover">
            <thead>
              <tr>
                <td class="text-left required">Item Value Name</td>
                <td></td>
              </tr>
            </thead>
            <tbody>
                                        </tbody>
            <tfoot>
              <tr>
                <td colspan="1"></td>
                <td class="text-left"><button type="button" onclick="addCustomFieldValue();"  data-toggle="tooltip" title="Add Custom Field" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button></td>
              </tr>
            </tfoot>
          </table>
                    </div>
                   
                      
                    <div class="clearfix"></div>
                    <div class="form-group col-md-4 pull-right">
                        <label style="width: 100%"> &nbsp;<br></label>
                            <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                    </div>
                     </div>
                </form>
                <?php } else{
                     echo '<div class="col-md-7"><h1 class="alert alert-info" role="alert">Hey !! You have reached Free limit of this month, Please buy license to continue.</h1></div>';
                }
?>
                <div class="clearfix"></div>
                
                            
                              
            </div>
	    		</div>
    		</div>
			</center>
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
                   url: 'check_priority.php?customer=1',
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
	html += '     <input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" />';
    html += '    </div>';
		html += '  </td>';
	html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
	html += '</tr>';	
	
	$('#custom-field-value tbody').append(html);
	
	custom_field_value_row++;
}
//--></script>


