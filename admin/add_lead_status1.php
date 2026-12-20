<!DOCTYPE html>
<?php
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
        if($custom){
             $custom_data =json_encode($custom);
        }else{
            $custom_data='';
        }
        // print_r($_REQUEST);
        // // foreach ($custom as $key => $value) {
        
        // die;/
        $query ="INSERT INTO stage_status (text,company_id,stage) VALUES ('".$custom_data."', '".$_SESSION['company_id']."','".$_GET['select']."')";
          $rstran = mysql_query($query, $db) or die (mysql_error($db));
        // }


        print'<script>alert ("Edit Custom Status Successfully");</script>';  
        print'<script>window.location="add_lead_status1.php?select='.$_GET['select'].'";</script>';
    }
     
	?>
<html lang="en">
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a > Stage Status</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1> Stage Status</h1>
        </section>
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Stage Status
                </div>
              </div>
  <div class="col-md-12">
    <form action="add_lead_status1.php" method="GET">
                                 <div class="form-group">
                                    <label class="control-label"></label>
                                    <select class="form-control border-radius" name="select" id="da"  >
                                        <option value="">Select Stage</option>
                                        <?php


                                         ?>
                                        
                                           <option <?php if ($_GET['select'] == 1) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='1'>Stage 1</option>
                                           <option <?php if ($_GET['select'] == 2) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='2'>Stage 2</option>
                                           <option <?php if ($_GET['select'] == 3) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='3'>Stage 3</option>
                                           <option <?php if ($_GET['select'] == 4) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='4'>Stage 4</option>
                                           <option <?php if ($_GET['select'] == 5) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='5'>Stage 5</option>
                                           <option <?php if ($_GET['select'] == 6) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='6'>Stage 6</option>
                                             <option <?php if ($_GET['select'] == 7) {
                                            echo "Selected";
                                             # code...
                                           } ?> value='7'>Stage 7</option>
                                  
                                      </select>
                                  </div>
                                  <input type="submit" class="btn btn-primary" value="Submit">
                                </form>
                              </div>    
                              <script>
                               
                              </script>
            <div class="portlet-body form">
                <div class="col-md-5">
                        

                    <?php  
                    // $hidden 
                        $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '".$_GET['select']."'  order by id DESC";
                        // print_r($qrycat);
                        
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $cat='';
                        $ipi=0;
                        $row_cat = mysql_fetch_assoc($rscat);
                        // $row_cat = $row_cat['text'];
                        // print_r($row_cat);
                        // die;
                        // $row_cat = ["Contacted","Contacting","Engaging","Cold Lead","Warm Lead ","Not Interested","Quotation Sent","Junk Lead ","Lost Lead","Follow Up Done ","New Sale / FiXed Price","Meeting Done","On Hold","Call Back","New Lead","Converted","Visited","ANSWER"];
                        // print_r($row_cat);
                        // while($row_cat = mysql_fetch_assoc($rscat))
                        // {  
                        // $a_link="edit_extra_information.php?field_sno=".$row_cat['sno'];
                        // $edit_link ="";
                        // $delete_link ="";
                        //                                    if($row_cat['type'] == 'select'){
                        $df =  json_decode($row_cat['text']);
                        // $custom_checked =  json_decode($row_cat['qualified_data']);
                        // $custom_checked_f = json_decode($row_cat['qualified_followup']);
                        // $cust_col_name =$row_cat['field_name'];
                        ?> 
                            <!-- <div class="col-md-12">
                                 <div class="form-group">
                                    <label class="control-label"><?php echo $row_cat['field_name']; ?></label>
                                    <select class="form-control no-border-radius" name="col_<?php echo $ipi;?>"  >
                                        <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                        <?php  foreach($df as $re)
                                            {
                                            echo "<option value='$re'>1</option>";
                                //                                                        echo $re;
                                            }
                                            ?>
                                      </select>
                                  </div>
                              </div>     --> 
                            <?php
                            //                                    } 
                        // }
                        ?> 
                </div>
                
                <form role="form" method="post" class="form-horizontal" action="add_lead_status1.php?select=<?php echo $_GET['select'] ?>" enctype="multipart/form-data">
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
                           
                            <td class="text-left required">Item Value Name</td>
                            <!--<td class="text-right">Sort Order</td>-->
                            <td></td>
                          </tr>
                        </thead>
                        <tbody>
                         
                          
                          <?php 
                          // print_r($row_cat);
                          // die;
                            if($df) { 
                               $upo=0;
                                foreach($df as $re){
                                    $upo++;  
                                      


                                      ?>
                                    <tr id="custom<?php echo $upo;?>"> 

                                      <input type="hidden" name="stage" value="<?php echo $_GET['select'] ?>">

                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="<?php echo $re;?>"  class="form-control" maxlength="20">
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

var custom_field_value_row = 200; 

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


