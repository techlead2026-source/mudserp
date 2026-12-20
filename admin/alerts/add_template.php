<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
		    //visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Whatsapp Template Add Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

 mysqli_set_charset($conn, "utf8mb4");
 
 
if (isset($_POST['submit'])) {

    // 1. Allowed WhatsApp template variables
    $allowed_vars = array(
        'lead_name',
        'product_category',
        'product_service',
        'lead_source',
        'lead_status'
    );

    // 2. Get variable count
    $variable_count = isset($_POST['variable_count'])
        ? (int)$_POST['variable_count']
        : 0;

    // 3. Get selected variables
    $selected_vars = isset($_POST['variable_mapping'])
        ? $_POST['variable_mapping']
        : array();

    if (!is_array($selected_vars)) {
        die('Invalid variable mapping.');
    }

    // 4. Validate variable count
    if ($variable_count < 0 || $variable_count > 5) {
        die('Invalid variable count. Only 0 to 5 variables allowed.');
    }

    // 5. Validate count matches selected variables
    if (php8_count($selected_vars) != $variable_count) {
        die('Variable count does not match selected variables.');
    }

    // 6. Validate selected variable names
    foreach ($selected_vars as $var) {

        if (!in_array($var, $allowed_vars, true)) {
            die('Invalid template variable: ' . htmlspecialchars($var));
        }
    }

    // 7. Convert variable mapping to JSON
    $variable_mapping = mysqli_real_escape_string(
        $conn,
        json_encode(array_values($selected_vars))
    );

    // 8. Get form values
    $name = isset($_POST['name'])
        ? trim($_POST['name'])
        : '';

    $template_type = isset($_POST['template_type'])
        ? trim($_POST['template_type'])
        : '';

    $content = isset($_POST['editor1'])
        ? $_POST['editor1']
        : '';

    $company_id = (int)$_SESSION['company_id'];

    // 9. Save template
    if ($name != '' && $template_type != '') {

        $qryupdate = "
            INSERT INTO tbl_wttsup_automation_template
            (
                name,
                content,
                company_id,
                template_name,
                variable_count,
                variable_mapping
            )
            VALUES
            (
                '".mysqli_real_escape_string($conn, $name)."',
                '".mysqli_real_escape_string($conn, $content)."',
                '".$company_id."',
                '".mysqli_real_escape_string($conn, $template_type)."',
                '".$variable_count."',
                '".$variable_mapping."'
            )
        ";

        $result = mysqli_query($conn, $qryupdate)
            or die(mysqli_error($conn));

        visited(
            $_SERVER['REMOTE_ADDR'],
            'Added:Push Alerts Management/Added Whatsapp Template',
            $_SERVER['REQUEST_URI'],
            isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
        );

        echo '<script>
            alert("Template saved successfully");
            window.location.href="wttsup_automation_template.php";
        </script>';

        exit;

    } else {

        echo '<script>
            alert("Please enter Label Name and Template Name");
            window.location.href="wttsup_automation_template.php";
        </script>';

        exit;
    }
}

	       //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 	
		
		
		//ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

		// Get WhatsApp key status
$qry_exist = "SELECT id, status FROM mudsborg_ps_alert.whatsapp_key_ps WHERE company_id = '".$_SESSION['company_id']."'";
$dataExist = mysqli_query($conn, $qry_exist);
$result_data = mysqli_fetch_assoc($dataExist);





		     
	?>

<!----------------------- Start : Your page Content ----------------------->
	<style>
	.fa.fa-microphone{
		    float: right;
    bottom: 27px;
    position: relative;
    font-size: 21px;
    right: 20px;
}

@media screen and (max-width:700px){
	.content-header{
		margin-top:80px;
	}
}
	
	</style>
      <!-- Content Wrapper. Contains page content -->
	  <div style="min-height: 903px;" class="content-wrapper">
<section class="content-header">
 
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row" style="margin-top:60px;">
                    <div class="">
                     
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Add Template </h4>
                                </div>
                                 
                                 
                            </div>
                            <div class="box-body">
                                <form role="form" method="post" action="">
								
							<div class="col-md-4">   
    <div class="form-group">
        <label>Label Name</label>
       <input type="text" class="form-control" name="template_type" required>
    </div>
</div>


								<div class="col-md-4">
								 <div class="form-group">
        <label>Template Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Template Name" id="output">
									
								</div>
								</div>
								
								
								<div class="col-md-4">
    <div class="form-group">
        <label>Number of Variables</label>
        <select id="variable_count" class="form-control"
                onchange="showVariableFields()">
            <option value="0">0</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
    </div>
</div>

<div class="col-md-12">
    <div class="row" id="variable_fields"></div>
</div>

<script>
function showVariableFields() {
    var count = parseInt(document.getElementById('variable_count').value);
    var html = '';

    var options = `
        <option value="">Select Variable</option>
        <option value="lead_name">Lead Name</option>
        <option value="product_category">Product Category</option>
        <option value="product_service">Product Service</option>
        <option value="lead_source">Lead Source</option>
        <option value="lead_status">Lead Status</option>
    `;

    for (var i = 1; i <= count; i++) {
        html += '<div class="col-md-4"><div class="form-group">' +
                '<label>Variable ' + i + '</label>' +
                '<select name="variable_mapping[]" class="form-control" required>' +
                options +
                '</select></div></div>';
    }

    document.getElementById('variable_fields').innerHTML = html;
}
</script>

		
								   
								  
								   
								   <div class="col-md-12">
									<div class="form-actions right" style="text-align:right;">
									 <button type="reset" class="btn default no-border-radius">Reset</button>
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius" style="margin:0px 10px">Save Template</button>
                             
                              
                            </div>
                            </div>
                                </form> 
                            </div>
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
        </section>
      </div>
	    </section>
		</div>
<!-- End : Your page Content -->
<!--<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>-->
<?php include_once("footer.php"); ?>

