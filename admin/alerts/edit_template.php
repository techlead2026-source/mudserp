<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
     if ($val==1)
     {
		  mysqli_set_charset($conn, "utf8mb4");
		 // error_reporting(E_ALL);
// ini_set('display_errors', 1);

		    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Whatsapp Template Edit Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

if (isset($_POST['submit'])) {

    $allowed_vars = array(
        'lead_name',
        'product_category',
        'product_service',
        'lead_source',
        'lead_status'
    );

    $variable_count = isset($_POST['variable_count'])
        ? (int)$_POST['variable_count']
        : 0;

    $selected_vars = isset($_POST['variable_mapping'])
        ? $_POST['variable_mapping']
        : array();

    // Validate mapping
    if (!is_array($selected_vars)) {
        die('Invalid variable mapping.');
    }

    if ($variable_count < 0 || $variable_count > 5) {
        die('Invalid variable count.');
    }

    if (php8_count($selected_vars) != $variable_count) {
        die('Variable count does not match selected variables.');
    }

    foreach ($selected_vars as $var) {
        if (!in_array($var, $allowed_vars, true)) {
            die('Invalid template variable.');
        }
    }

    // Convert mapping to JSON
    $variable_mapping = mysqli_real_escape_string(
        $conn,
        json_encode(array_values($selected_vars))
    );

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $company_id = (int)$_SESSION['company_id'];

    $name = mysqli_real_escape_string(
        $conn,
        isset($_POST['name']) ? trim($_POST['name']) : ''
    );

    $template_type = mysqli_real_escape_string(
        $conn,
        isset($_POST['template_type']) ? trim($_POST['template_type']) : ''
    );

    $content = mysqli_real_escape_string(
        $conn,
        isset($_POST['editor1']) ? $_POST['editor1'] : ''
    );

    if ($id <= 0 || $name == '' || $template_type == '') {
        die('Invalid template details.');
    }

    $qryupdate = "
        UPDATE tbl_wttsup_automation_template
        SET
            name = '$name',
            content = '$content',
            template_name = '$template_type',
            variable_count = '$variable_count',
            variable_mapping = '$variable_mapping'
        WHERE id = '$id'
        AND company_id = '$company_id'
        LIMIT 1
    ";

    $result = mysqli_query($conn, $qryupdate)
        or die(mysqli_error($conn));

    if ($result) {

        visited(
            $_SERVER['REMOTE_ADDR'],
            'Updated:Push Alerts Management/Updated Whatsapp Template',
            $_SERVER['REQUEST_URI'],
            isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
        );

        echo '<script>
            alert("Template updated successfully");
            window.location.href="wttsup_automation_template.php";
        </script>';

        exit;

    } else {

        echo '<script>
            alert("There is some error, please try again");
        </script>';
    }
}


    $qrytransv="select * from tbl_wttsup_automation_template where id='".$_GET['id']."'";
    $rstransv = mysqli_query($conn, $qrytransv) or die (mysqli_error($conn));
	  $rowtransv1 = mysqli_fetch_array($rstransv);
	  
	  
	  // Old saved variable count
$old_variable_count = isset($rowtransv1['variable_count'])
    ? (int)$rowtransv1['variable_count']
    : 0;

// Old saved variable mapping
$old_variable_mapping = json_decode(
    $rowtransv1['variable_mapping'],
    true
);

if (!is_array($old_variable_mapping)) {
    $old_variable_mapping = array();
}

		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
		// Get WhatsApp key status
$qry_exist = "SELECT id, status FROM mudsborg_ps_alert.whatsapp_key_ps WHERE company_id = '".$_SESSION['company_id']."'";
$dataExist = mysqli_query($conn, $qry_exist);
$result_data = mysqli_fetch_assoc($dataExist);



          
	?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
	  <style>
	 
	
      @media screen and (max-width:786px){
		 .cus-list{
			 margin-top:10px;
		 } 
		 .template-formm{
			 padding:0;
		 }
		 .form-actions .btn.default{
			 margin-right:5px;
		 }
	  }
	  .fa.fa-microphone{
		  position:relative;
		  float:right;
		  bottom:30px;
		  font-size:30px;
		  right:15px;
	  }
	  @media screen and (max-width:700px){
	.content-header{
		margin-top:80px;
	}
}
	
      </style> 
        <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-header">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 template-formm">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20" style="">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Update Template
                                </div>
                            </div>

                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
									
																<div class="col-md-4">   
    <div class="form-group">
        <label>Label Name</label>
       <input type="text" class="form-control" name="template_type" value="<?=$rowtransv1['template_name'];?>" required>
    </div>
</div>


									<div class="col-md-4">
								 <div class="form-group">
        <label>Template Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['name'];?>" id="output">
								
                                   </div>
                                   </div>
								   
								   
								 <div class="col-md-4">
    <div class="form-group">
        <label>Number of Variables</label>

        <select
            name="variable_count"
            id="variable_count"
            class="form-control"
            onchange="showVariableFields()"
            required
        >

            <?php for ($i = 0; $i <= 5; $i++) { ?>

                <option
                    value="<?php echo $i; ?>"
                    <?php
                    if ($old_variable_count == $i) {
                        echo 'selected';
                    }
                    ?>
                >
                    <?php echo $i; ?>
                </option>

            <?php } ?>

        </select>
    </div>
</div>

<div class="col-md-12">
    <div class="row" id="variable_fields"></div>
</div>

<script>

// Previously saved mapping from PHP
var oldVariableMapping = <?php echo json_encode($old_variable_mapping); ?>;

// Available variables
var variableOptions = [
    {value: 'lead_name', label: 'Lead Name'},
    {value: 'product_category', label: 'Product Category'},
    {value: 'product_service', label: 'Product Service'},
    {value: 'lead_source', label: 'Lead Source'},
    {value: 'lead_status', label: 'Lead Status'}
];

function showVariableFields(useOldValues) {

    var count = parseInt(
        document.getElementById('variable_count').value,
        10
    ) || 0;

    var html = '';

    for (var i = 0; i < count; i++) {

        var selectedValue = '';

        // Load previously selected variables
        if (useOldValues && oldVariableMapping[i]) {
            selectedValue = oldVariableMapping[i];
        }

        html += '<div class="col-md-4">';
        html += '<div class="form-group">';
        html += '<label>Variable ' + (i + 1) + '</label>';

        html += '<select name="variable_mapping[]" class="form-control" required>';

        html += '<option value="">Select Variable</option>';

        for (var j = 0; j < variableOptions.length; j++) {

            var option = variableOptions[j];

            var selected = (
                selectedValue === option.value
            ) ? ' selected' : '';

            html += '<option value="' + option.value + '"' + selected + '>';
            html += option.label;
            html += '</option>';
        }

        html += '</select>';
        html += '</div>';
        html += '</div>';
    }

    document.getElementById('variable_fields').innerHTML = html;
}

// Automatically load old selected variables on page load
document.addEventListener('DOMContentLoaded', function() {
    showVariableFields(true);
});

</script>
								   
								   

								   
								  
								   
								   
								   
								   <div class="col-md-12">
									<div class="form-actions right" style="text-align:right;">
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Update Template</button>
							  
                              <button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                            </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
           
													        <div class="row">
            <div class="col-md-12">
                <div class="box box-default no-border-radius">
                    <div style="cursor: move;" class="box-header ui-sortable-handle">
                        <h3 class="box-title">Important Note-</h3>
                    </div>
                    <div class="box-body">
This WhatsApp template is dynamic and supports the following variables only:
<h3>Lead Nurturing Template Variable</h3>
<ul>
<li>#lead_name-Name of the lead</li>
<li>#product_category-Category of the lead</li>
<li>#product_service-Service of the lead</li>
<li>#lead_source-Source of the lead</li>
<li>#lead_status-status of the lead</li>
</ul>


⚠️ Please do not modify or add any other placeholders. These variables will be automatically replaced with actual lead data during message delivery.


                    </div>
                </div>
            </div>
        </div>
		 </div>
        </section>
      </div>
<!-- End : Your page Content -->
<!--<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>-->
<?php include_once("footer.php"); ?>


<?php
}

	 ?>
	 
	