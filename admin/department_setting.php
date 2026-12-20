<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
     
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Department Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//     
     
  
	  
	 if (isset($_POST['submit']))
         { 
                 
                $custom =$_REQUEST['custom']; 
                if($custom){
                     $custom_data =json_encode($custom);
                }else{
                    $custom_data='';
                }
//                echo "KKR";
//                echo $custom_data;
                $comp_id =$_SESSION['company_id']; 
                $qrycat="select * from department_list where company_id='".$_SESSION['company_id']."'";
                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                 $rowre = mysql_fetch_assoc($rscat); 
                if($rowre){
                  $query="update department_list set "
                        . "name='".$custom_data."'" 
                        . " where company_id='".$comp_id."'";   
                }else{
                   $query ="INSERT INTO department_list (name,company_id)
VALUES ('$custom_data', $comp_id)"; 
                }
//		echo $query;		
                $rstran = mysql_query($query, $db) or die (mysql_error($db));    
            

    print'<script>alert ("Department Setting Successfully");</script>';  
     print'<script>window.location="department_setting.php?p=1";</script>';
         }
     
	 ?>
<html lang="en">
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a > Department Setting</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1> Department Setting</h1>
        </section>
  
  
  
  
  
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Department Setting
                </div>
              </div>
  
            <div class="portlet-body form">
                <div class="col-md-5">
                     <?php  
                                  $qrycat="select * from department_list where company_id='".$_SESSION['company_id']."'";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                {  
                                $edit_link ="";
                                $delete_link ="";
//                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['name']); 
                                          ?> 
                                    <div class="col-md-12">
                                         <div class="form-group">
                                            <label class="control-label">Department</label>
                                            <select class="form-control no-border-radius"   >
                                                <option value="">Select Department</option>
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
                
                <form role="form" method="post" class="form-horizontal" action="department_setting.php" enctype="multipart/form-data">
                     <div class="col-md-7">
                        <p>&nbsp;</p>
                       
                    <label class="col-md-4"> Box Field Name</label>
                    <div class="form-group col-md-6">
                        <input type="text" name="field-name" value="Department" readonly="" placeholder="Box Field Name" class="form-control" />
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
	html += '     <input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" />';
    html += '    </div>';
		html += '  </td>';
	html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
	html += '</tr>';	
	
	$('#custom-field-value tbody').append(html);
	
	custom_field_value_row++;
}
//--></script>


