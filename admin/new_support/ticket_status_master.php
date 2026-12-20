<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val==1)
{
	
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);  
     
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Update Status Color Code & Status Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================//     
     
  
	  


if (isset($_POST['submit'])) 
{
    $company_id = $_SESSION['company_id'];
    $old_status_q = mysqli_query($db, "SELECT status_data FROM custom_ticket_status WHERE company_id='$company_id'");
    $old_custom_list = [];
    if (mysqli_num_rows($old_status_q) > 0) {
        $old_row = mysqli_fetch_assoc($old_status_q);
        $old_custom_list = json_decode($old_row['status_data'], true);
    }
    $custom = $_REQUEST['custom'];       
    $status_colors = $_REQUEST['status_color'];

    $custom_data = $custom ? json_encode($custom) : "";


    $combined = [];
    foreach ($custom as $key => $name) {
        if (!empty($name) && isset($status_colors[$key])) {
            $combined[] = $name . ':' . $status_colors[$key];
        }
    }

    $status_color_string = implode(',', $combined);

    $rename_map = [];

    if (!empty($old_custom_list)) {
        for ($i = 0; $i < php8_count($old_custom_list); $i++) {
            if (isset($custom[$i]) && $old_custom_list[$i] != $custom[$i]) {
                $rename_map[$old_custom_list[$i]] = $custom[$i];
            }
        }
    }

   
    if (!empty($rename_map)) {
        foreach ($rename_map as $old => $new) {
            mysqli_query($db, "
                UPDATE support_tktdetails 
                SET status='$new',last_update = last_update
                WHERE status='$old' AND company_id='$company_id'
            ");
			
			  mysqli_query($db, "
                UPDATE support_tkt_trans 
                SET status='$new'
                WHERE status='$old' AND company_id='$company_id'
            ");
        }
    }

  
    $check = mysqli_query($db, "SELECT sno FROM custom_ticket_status WHERE company_id='$company_id'");

    if (mysqli_num_rows($check) > 0) {
       
        $sql = "UPDATE custom_ticket_status 
                SET status_data='$custom_data',
                    status_color='$status_color_string'
                WHERE company_id='$company_id'";
    } 
    else {
       
        $sql = "INSERT INTO custom_ticket_status (status_data, status_color, company_id) 
                VALUES ('$custom_data', '$status_color_string', '$company_id')";
    }

    mysqli_query($db, $sql) or die(mysqli_error($db));
  visited($_SERVER['REMOTE_ADDR'], 'Updated:Admin/Updated Ticket Color Code Status  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    echo "<script>alert('Status updated successfully');window.location='ticket_status_master.php';</script>";
}





$company_id = $_SESSION['company_id'];
$q = mysqli_query($db, "SELECT * FROM custom_ticket_status WHERE company_id='$company_id'");
$row = mysqli_fetch_assoc($q);

// Existing custom statuses
$custom_list = [];
if (!empty($row['status_data'])) {
    $custom_list = json_decode($row['status_data'], true);
}

$status_colors = [];
if (!empty($row['status_color'])) {
    $pairs = explode(",", $row['status_color']);
    foreach ($pairs as $p) {
        list($name, $color) = explode(":", $p);
        $status_colors[$name] = $color;
    }
}
?>
     
	
<html lang="en">
<style>
@media screen and (max-width:768px){
	.select-div-lead{
		padding:0;
	}
	.portlet.box > .portlet-body {
			margin-bottom:20px;
	}
}
</style>
  <body>
  
  <div style="min-height: 903px;" class="">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a > Edit Custom Status</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1> Update Ticket Color Code & Status</h1>
		   <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section>
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                   Update Ticket Color Code & Status Master
                </div>
              </div>
  
            <div class="portlet-body form">
               
                
                <form role="form" method="post" class="form-horizontal" action="ticket_status_master.php" enctype="multipart/form-data">
                     <div class="col-md-7">
                    <div class="form-group col-md-10">
                        <table id="custom-field-value" class="table table-striped table-bordered table-hover">
                        <thead>
                          <tr>
                            <td class="text-left required">Enabling status color</td>
                            <td class="text-left required">Item Value Name</td>
                            <td></td>
                          </tr>
                        </thead>
                        
    <tbody>
        <tr>
		 <td><input type="color" value="#3788d8" disabled></td>
            <td><input type="text" value="New Open" readonly class="readonly-input"></td>
           
            <td>—</td>
        </tr>
        <tr>
		 <td><input type="color" value="#ecf71e" disabled></td>
            <td><input type="text" value="In Progress" readonly class="readonly-input"></td>
           
            <td>—</td>
        </tr>
        <tr>
		  <td><input type="color" value="#04ad0a" disabled></td>
            <td><input type="text" value="Closed" readonly class="readonly-input"></td>
          
            <td>—</td>
        </tr>

        <?php
		$upo = 1;
        if (!empty($custom_list)) {
            foreach ($custom_list as $c) {
                $sel_color = isset($status_colors[$c]) ? $status_colors[$c] : "#3788d8";
                ?>
               <tr id="custom<?php echo $upo;?>"> 
				 <td><input type="color" name="status_color[]" value="<?= $sel_color ?>"></td>
                   
				   <td><input type="text" name="custom[]" value="<?= $c ?>" required></td>
                  <td>
    <button type="button" class="btn btn-danger" 
        onclick="deleteStatus('<?= $c ?>','custom<?= $upo ?>')">
        <i class="fa fa-trash"></i>
    </button>
</td>
                </tr>
                <?php
				$upo++;
            }
        }
        ?>

    </tbody>
                        <tfoot>
                          <tr>
                            <td colspan="1"></td>
                            <td class="text-left"></td>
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
    html += '<td>';
    html += '   <input type="color" name="status_color[]">';
    html += '</td>';
    html += '<td class="text-left">';
    html += '    <div class="input-group1">';
    html += '        <input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" maxlength="50" />';
    html += '    </div>';
    html += '</td>';
    html += '<td class="text-left">';
    html += '   <button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger">';
    html += '      <i class="fa fa-minus-circle"></i>';
    html += '   </button>';
    html += '</td>';
    html += '</tr>';
    $('#custom-field-value tbody').append(html);
    custom_field_value_row++;
}


function deleteStatus(name, rowID) {
	
	// alert(name);
	// alert(rowID);

    if (!confirm("Are you sure you want to delete this status?")) return;

    $.ajax({
        url: "delete_custom_support_status.php",
        type: "POST",
        data: { status_name: name },
        success: function(response) {

            response = response.trim();

            if (response === "IN_USE") {
                alert("This status is already used in tickets. You cannot delete it.");
            }
            else if (response === "DELETED") {
                $("#" + rowID).remove();
                alert("Status deleted successfully.");
            }
            else {
                alert("Something went wrong.");
            }
        }
    });
}

   
//--></script>


